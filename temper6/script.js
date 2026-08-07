/**
 * TEMPER6 — Server Room Temperature Monitor
 * script.js — All client-side logic
 *
 * Security notes:
 * - All DOM writes use textContent (never innerHTML) to prevent XSS.
 * - Data from data_fetcher.php is treated as untrusted; only numeric/string
 *   fields are used and parsed safely.
 * - No user input is accepted or reflected to the DOM.
 * TODO(security): If auth is ever required, add HttpOnly cookie-based session
 *   and CSRF tokens on any state-changing requests.
 */

'use strict';

/* ══════════════════════════════════════════
   CONSTANTS
══════════════════════════════════════════ */
const OVERHEAT_THRESHOLD = 27.0;   // °C
const POLL_INTERVAL_MS = 10000;  // 10 seconds
const CLOCK_INTERVAL_MS = 1000;   // 1 second
const CHART_MAX_POINTS = 20;
const WIB_OFFSET_HOURS = 7;      // UTC+7 — Waktu Indonesia Barat
const WITA_OFFSET_HOURS = 8;      // UTC+8 — Waktu Indonesia Tengah
const VERSION_CHECK_INTERVAL_MS = 60000; // 60 seconds — smart auto-refresh polling
const RELOAD_TOAST_DURATION_MS = 2500;   // how long the "Updating..." toast shows before reload

// Ring gauge constants (SVG circle r=80 → circumference ≈ 502.65)
const RING_CIRCUMFERENCE = 2 * Math.PI * 80;
const TEMP_RING_MIN = 15;     // °C → 0 %
const TEMP_RING_MAX = 40;     // °C → 100 %

/* ══════════════════════════════════════════
   DOM REFERENCES
══════════════════════════════════════════ */
const elTempDisplay = document.getElementById('temp-display');
const elStatusPill = document.getElementById('status-pill');
const elStatusText = document.getElementById('status-text');
const elSensorDate = document.getElementById('sensor-date');
const elSensorTime = document.getElementById('sensor-time');
const elHeaderDate = document.getElementById('header-date');
const elConnectionBadge = document.getElementById('connection-badge');
const elConnectionText = document.getElementById('connection-text');
const elConnectionDot = document.querySelector('#connection-badge .badge-dot');
const elChartMeta = document.getElementById('chart-meta');
const elSkeletonOverlay = document.getElementById('skeleton-overlay');
const elTempPanel = document.getElementById('temp-panel');
const elRingFill = document.getElementById('ring-fill');
const elWibTime = document.getElementById('wib-time');
// NOTE: element ID in index.php remains "wit-time" for the second clock
// card, but that card now displays WITA (UTC+8), not WIT (UTC+9).
const elWitaTime = document.getElementById('wit-time');
const elUpdateToast = document.getElementById('update-toast');

/* ══════════════════════════════════════════
   CHART SETUP (isolated — failure here must
   NOT stop the clocks or data fetching)
══════════════════════════════════════════ */
let tempChart = null;

function initChart() {
    try {
        // Guard: Chart.js must be available
        if (typeof Chart === 'undefined') {
            console.warn('[temper6] Chart.js not loaded — chart disabled.');
            return;
        }

        const chartCtx = document.getElementById('temp-chart').getContext('2d');

        tempChart = new Chart(chartCtx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    borderColor: '#00f2ff',
                    backgroundColor: (ctx) => {
                        const gradient = ctx.chart.ctx.createLinearGradient(
                            0, 0, 0, ctx.chart.height
                        );
                        gradient.addColorStop(0, 'rgba(0, 242, 255, 0.18)');
                        gradient.addColorStop(1, 'rgba(0, 242, 255, 0.0)');
                        return gradient;
                    },
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.45,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#00f2ff',
                    pointBorderColor: 'rgba(0, 242, 255, 0.3)',
                    pointBorderWidth: 2,
                    pointHitRadius: 14,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(6, 13, 26, 0.92)',
                        borderColor: 'rgba(0, 242, 255, 0.3)',
                        borderWidth: 1,
                        titleColor: '#64748b',
                        bodyColor: '#00f2ff',
                        titleFont: { family: "'JetBrains Mono', monospace", size: 11 },
                        bodyFont: { family: "'JetBrains Mono', monospace", size: 14, weight: '700' },
                        padding: 12,
                        callbacks: {
                            label: (ctx) => ' ' + ctx.parsed.y.toFixed(2) + ' °C',
                        }
                    }
                },
                scales: {
                    y: {
                        min: 18,
                        max: 32,
                        grid: {
                            color: 'rgba(0, 242, 255, 0.04)',
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#475569',
                            font: { family: "'JetBrains Mono', monospace", size: 11 },
                            callback: (val) => val + '°',
                            maxTicksLimit: 6,
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#475569',
                            font: { family: "'JetBrains Mono', monospace", size: 10 },
                            maxRotation: 0,
                            maxTicksLimit: 8,
                        }
                    }
                }
            }
        });
    } catch (err) {
        // Chart failure must not propagate — clocks and data fetch run independently.
        console.warn('[temper6] Chart init failed:', err.message);
        tempChart = null;
    }
}

/* ══════════════════════════════════════════
   CLOCK — WIB & WITA (client-side, per second,
   fully independent from data fetch & chart)
══════════════════════════════════════════ */

/** Returns a Date object adjusted by `offsetHours` from UTC */
function getOffsetDate(offsetHours) {
    const now = new Date();
    const utcMs = now.getTime() + now.getTimezoneOffset() * 60000;
    return new Date(utcMs + offsetHours * 3600000);
}

/** Zero-pad a number to 2 digits */
function pad2(n) {
    return String(n).padStart(2, '0');
}

/** Format time as HH:MM:SS */
function formatTime(d) {
    return pad2(d.getHours()) + ':' + pad2(d.getMinutes()) + ':' + pad2(d.getSeconds());
}

const DAY_NAMES = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const MONTH_NAMES = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
];

/** Format date as "Selasa, 8 Juli 2026" */
function formatDateLong(d) {
    return DAY_NAMES[d.getDay()] + ', ' +
        d.getDate() + ' ' +
        MONTH_NAMES[d.getMonth()] + ' ' +
        d.getFullYear();
}


function tickClocks() {
    try {
        const wib = getOffsetDate(WIB_OFFSET_HOURS);
        const wita = getOffsetDate(WITA_OFFSET_HOURS);

        elWibTime.textContent = formatTime(wib);
        elWitaTime.textContent = formatTime(wita);

        // Header date tracks WIB
        elHeaderDate.textContent = formatDateLong(wib);
    } catch (err) {
        // Clock errors must not stop data fetching or charting.
        console.warn('[temper6] Clock tick failed:', err.message);
    }
}

/* ══════════════════════════════════════════
   RING GAUGE
══════════════════════════════════════════ */

function updateRing(temp, isOverheat) {
    try {
        const clamped = Math.max(TEMP_RING_MIN, Math.min(TEMP_RING_MAX, temp));
        const ratio = (clamped - TEMP_RING_MIN) / (TEMP_RING_MAX - TEMP_RING_MIN);
        const offset = RING_CIRCUMFERENCE * (1 - ratio);

        elRingFill.style.strokeDashoffset = offset.toFixed(2);
        elRingFill.style.stroke = isOverheat ? '#ff4060' : '#00f2ff';
        elRingFill.style.filter = isOverheat
            ? 'drop-shadow(0 0 10px rgba(255,64,96,0.8))'
            : 'drop-shadow(0 0 8px rgba(0,242,255,0.8))';
    } catch (err) {
        console.warn('[temper6] Ring update failed:', err.message);
    }
}

/* ══════════════════════════════════════════
   CONNECTION STATUS UI
══════════════════════════════════════════ */

function setConnectionOnline() {
    elConnectionBadge.className = 'online';
    elConnectionText.textContent = 'ONLINE';
    elConnectionDot.classList.remove('pulsing');
}

function setConnectionOffline() {
    elConnectionBadge.className = 'offline';
    elConnectionText.textContent = 'OFFLINE';
    elConnectionDot.classList.add('pulsing');
}

function setConnectionScanning() {
    elConnectionBadge.className = 'scanning';
    elConnectionText.textContent = 'SCANNING';
    elConnectionDot.classList.remove('pulsing');
}

/* ══════════════════════════════════════════
   TEMPERATURE UI UPDATE
══════════════════════════════════════════ */

function applyNormalState(temp) {
    elTempDisplay.textContent = temp.toFixed(1) + '°C';
    elTempDisplay.classList.remove('overheat');
    elTempPanel.classList.remove('overheat-active');

    elStatusPill.className = 'normal';
    elStatusText.textContent = 'NORMAL';

    if (tempChart) {
        tempChart.data.datasets[0].borderColor = '#00f2ff';
        tempChart.data.datasets[0].pointBackgroundColor = '#00f2ff';
    }
}

function applyOverheatState(temp) {
    elTempDisplay.textContent = temp.toFixed(1) + '°C';
    elTempDisplay.classList.add('overheat');
    elTempPanel.classList.add('overheat-active');

    elStatusPill.className = 'overheat';
    elStatusText.textContent = 'OVERHEAT';

    if (tempChart) {
        tempChart.data.datasets[0].borderColor = '#ff4060';
        tempChart.data.datasets[0].pointBackgroundColor = '#ff4060';
    }
}

function applySkeletonState() {
    elTempDisplay.textContent = '--°C';
    elStatusPill.className = 'scanning';
    elStatusText.textContent = 'SCANNING';
}

/* ══════════════════════════════════════════
   DATA FETCH  (isolated — failure here must
   NOT stop the clocks)
══════════════════════════════════════════ */

let isFirstFetch = true;

async function updateMonitor() {
    try {
        if (isFirstFetch) {
            setConnectionScanning();
        }

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 8000);

        let res;
        try {
            res = await fetch('data_fetcher.php', {
                signal: controller.signal,
                cache: 'no-store',
            });
            clearTimeout(timeoutId);
        } catch (fetchErr) {
            // Network error or abort (timeout)
            clearTimeout(timeoutId);
            throw fetchErr;
        }

        if (!res.ok) {
            throw new Error('HTTP ' + res.status);
        }

        const data = await res.json();

        // Validate JSON contract — must have temp (number), date, time
        if (data.error || typeof data.temp !== 'number' || !data.date || !data.time) {
            throw new Error('Invalid sensor data: ' + JSON.stringify(data));
        }

        // ── Successful response ──
        setConnectionOnline();
        elSkeletonOverlay.classList.add('hidden');
        isFirstFetch = false;

        const temp = data.temp;
        const time = data.time;   // HH:MM:SS from sensor log
        const date = data.date;   // YYYY-MM-DD from sensor log

        // Sensor timestamp display (from data_fetcher.php — NOT the live clock)
        elSensorDate.textContent = date;
        elSensorTime.textContent = time;
        elChartMeta.textContent = date;

        // Temperature & status
        const isOverheat = temp >= OVERHEAT_THRESHOLD;
        if (isOverheat) {
            applyOverheatState(temp);
        } else {
            applyNormalState(temp);
        }

        // Ring gauge
        updateRing(temp, isOverheat);

        // Chart update (only if chart successfully initialised)
        if (tempChart) {
            try {
                const labels = tempChart.data.labels;
                const dataset = tempChart.data.datasets[0];

                if (labels.length >= CHART_MAX_POINTS) {
                    labels.shift();
                    dataset.data.shift();
                }
                labels.push(time);
                dataset.data.push(temp);

                // Recalculate y-axis range dynamically with padding
                const allTemps = dataset.data;
                if (allTemps.length > 0) {
                    const minT = Math.min(...allTemps);
                    const maxT = Math.max(...allTemps);
                    const pad = 2;
                    tempChart.options.scales.y.min = Math.floor(minT - pad);
                    tempChart.options.scales.y.max = Math.ceil(maxT + pad);
                }

                tempChart.update('none');
            } catch (chartErr) {
                console.warn('[temper6] Chart update failed:', chartErr.message);
            }
        }

    } catch (err) {
        // Any unhandled error in this path → show offline state
        setConnectionOffline();
        applySkeletonState();
        if (isFirstFetch) {
            elSkeletonOverlay.classList.remove('hidden');
        }
        isFirstFetch = false;
        // No console.log of the full error object to avoid leaking internals.
        console.warn('[temper6] Monitor update failed:', err.message);
    }
}

/* ══════════════════════════════════════════
   SMART AUTO-REFRESH
   Polls version_check.php every VERSION_CHECK_INTERVAL_MS. If the
   returned version differs from the one captured on initial page load,
   one of index.php / script.js / style.css has just been updated on the
   server — reload the page automatically so the TV always shows the
   latest deployed version without anyone touching it.

   Fully isolated (own try-catch) — a failure here must NOT affect the
   clocks, chart, or temperature polling.
══════════════════════════════════════════ */

let initialVersion = null;
let reloadTriggered = false; // guard against double-reload if two ticks race

function showUpdateToast() {
    try {
        if (!elUpdateToast) return;
        elUpdateToast.classList.add('visible');
    } catch (err) {
        console.warn('[temper6] Update toast display failed:', err.message);
    }
}

async function checkForUpdates() {
    try {
        if (reloadTriggered) return; // already reloading, nothing more to do

        const res = await fetch('version_check.php', { cache: 'no-store' });
        if (!res.ok) {
            throw new Error('HTTP ' + res.status);
        }

        const data = await res.json();
        if (!data || typeof data.version !== 'string') {
            throw new Error('Invalid version payload: ' + JSON.stringify(data));
        }

        if (initialVersion === null) {
            // First successful check — just capture the baseline, no reload.
            initialVersion = data.version;
            return;
        }

        if (data.version !== initialVersion) {
            // Something changed on the server (index.php / script.js / style.css
            // was just edited/deployed) — reload the whole page.
            reloadTriggered = true;
            showUpdateToast();
            setTimeout(() => {
                window.location.reload();
            }, RELOAD_TOAST_DURATION_MS);
        }
    } catch (err) {
        // Network hiccup or endpoint temporarily unavailable — just skip this
        // tick and try again on the next interval. Never let this crash the
        // rest of the dashboard.
        console.warn('[temper6] Version check failed:', err.message);
    }
}

/* ══════════════════════════════════════════
   BOOTSTRAP — each module starts independently
══════════════════════════════════════════ */

// 1. Clocks — start immediately, tick every second
tickClocks();
setInterval(tickClocks, CLOCK_INTERVAL_MS);

// 2. Chart — init once (safe even if Chart.js failed to load)
initChart();

// 3. Data fetch — start immediately, poll every 10 s
updateMonitor();
setInterval(updateMonitor, POLL_INTERVAL_MS);

// 4. Smart auto-refresh — capture baseline immediately, then poll every 60 s
checkForUpdates();
setInterval(checkForUpdates, VERSION_CHECK_INTERVAL_MS);