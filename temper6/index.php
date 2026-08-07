<?php
/**
 * TEMPER6 — Server Room Temperature Dashboard
 * index.php — Main entry point (HTML only, no backend logic here)
 *
 * Security headers emitted here:
 *  - X-Content-Type-Options: nosniff
 *  - X-Frame-Options: DENY
 *  - Content-Security-Policy: restricts scripts/styles to CDN with SRI + self
 *  - Permissions-Policy: disables unused browser features
 *
 * TODO(security): If this dashboard is ever exposed to the public internet,
 *   add HTTP Basic Auth or IP-allowlist at the web server (nginx/apache) level.
 *   The current deployment is on a LAN-only IP (192.168.4.208), which limits
 *   exposure, but defence-in-depth is recommended.
 */

// ── Security Headers ──────────────────────────────────────────────────────────
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

// CSP: allows Chart.js from jsdelivr.net (pinned hash via SRI), Google Fonts,
// and our own self-hosted style.css / script.js.
// 'unsafe-inline' is NOT used for scripts.
// TODO(security): If a nonce-based approach is preferred, regenerate a nonce
//   per-request and pass it to the <script> / <style> tags.
header(
    "Content-Security-Policy: " .
    "default-src 'self'; " .
    "script-src 'self' https://cdn.jsdelivr.net; " .
    "style-src 'self' https://fonts.googleapis.com; " .
    "font-src https://fonts.gstatic.com; " .
    "img-src 'self' data:; " .
    "connect-src 'self'; " .
    "object-src 'none'; " .
    "frame-ancestors 'none';"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Real-time temperature monitoring dashboard for Server Room CGK — displays sensor temperature, WIB/WITA clocks, and live temperature trend chart.">
    <meta name="robots" content="noindex, nofollow">
    <title>Server Room CGK Monitor</title>

    <!-- Google Fonts (Inter + JetBrains Mono) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap"
        rel="stylesheet"
    >

    <!-- Dashboard Stylesheet -->
    <!-- Cache-busting: query string ?v= otomatis berubah tiap file di-edit
         (pakai filemtime), supaya browser tidak pakai versi lama dari cache
         saat auto-refresh dipicu oleh version_check.php + checkForUpdates(). -->
    <link rel="stylesheet" href="style.css?v=<?php echo @filemtime(__DIR__ . '/style.css') ?: time(); ?>">

    <!--
        Chart.js 4.4.4 via CDN with Subresource Integrity (SRI).
        NOTE: Pin to exact version and regenerate SRI hash if upgrading.
        Verify hash at: https://www.srihash.org/
    -->
    <script
        src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"
        integrity="sha384-NrKB+u6Ts6AtkIhwPixiKTzgSKNblyhlk0Sohlgar9UHUBzai/sgnNNWWd291xqt"
        crossorigin="anonymous"
        defer
    ></script>
</head>
<body>

<main class="dashboard-wrapper" role="main">

    <!-- ═══ HEADER BAR ═══════════════════════════════════════════════════ -->
    <header class="header-bar" aria-label="Dashboard header">
        <div class="header-brand">
            <div class="brand-icon" aria-hidden="true">
                <!-- Server Rack Animated SVG -->
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="server-rack-icon">
                    <rect x="3" y="4" width="18" height="4" rx="1" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="7" cy="6" r="1" fill="currentColor" opacity="0.7" />
                    <circle cx="17" cy="6" r="1" fill="#00f2ff" class="led-blink-1" />

                    <rect x="3" y="10" width="18" height="4" rx="1" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="7" cy="12" r="1" fill="currentColor" opacity="0.7" />
                    <circle cx="17" cy="12" r="1" fill="#00f2ff" class="led-blink-2" />

                    <rect x="3" y="16" width="18" height="4" rx="1" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="7" cy="18" r="1" fill="currentColor" opacity="0.7" />
                    <circle cx="17" cy="18" r="1" fill="#00f2ff" class="led-blink-3" />
                </svg>
            </div>
            <div class="brand-text-group">
                <span class="brand-title">Server Room CGK</span>
                <span class="brand-subtitle">Temperature Monitoring System</span>
            </div>
        </div>

        <div class="header-status-group">
            <div id="header-date" class="header-date-display" aria-live="polite" aria-label="Today's date">—</div>
            <div
                id="connection-badge"
                class="scanning"
                role="status"
                aria-live="polite"
                aria-label="Sensor connection status"
            >
                <span class="badge-dot" aria-hidden="true"></span>
                <span id="connection-text">SCANNING</span>
            </div>
        </div>
    </header>

    <!-- ═══ MAIN GRID ════════════════════════════════════════════════════ -->
    <div class="main-grid">

        <!-- ── LEFT COLUMN: Temperature Panel (spans 2 rows) ── -->
        <section
            id="temp-panel"
            class="card temp-panel"
            aria-label="Sensor temperature panel"
        >
            <!-- Skeleton overlay for first load -->
            <div id="skeleton-overlay" class="skeleton-overlay" aria-hidden="true">
                <span class="skeleton-text">Connecting sensor...</span>
            </div>

            <p class="panel-label">Server Room Temperature</p>

            <!-- Ring Gauge -->
            <div class="temp-ring-wrapper" role="img" aria-label="Sensor temperature indicator">
                <svg
                    class="temp-ring-svg"
                    viewBox="0 0 200 200"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <!-- Background ring -->
                    <circle class="ring-bg" cx="100" cy="100" r="80"/>
                    <!-- Filled arc — stroke-dashoffset controlled by JS -->
                    <circle
                        id="ring-fill"
                        class="ring-fill"
                        cx="100"
                        cy="100"
                        r="80"
                    />
                </svg>
                <div class="ring-center">
                    <div
                        id="temp-display"
                        aria-live="polite"
                        aria-label="Current temperature"
                    >--°C</div>
                    <div class="temp-unit">celsius</div>
                </div>
            </div>

            <!-- Status Pill -->
            <div class="status-container">
                <div
                    id="status-pill"
                    class="scanning"
                    role="status"
                    aria-live="polite"
                    aria-label="Temperature status"
                >
                    <span class="status-dot" aria-hidden="true"></span>
                    <span id="status-text">SCANNING</span>
                </div>
            </div>

            <!-- Sensor Timestamp (from data_fetcher.php) -->
            <div class="sensor-timestamp" aria-label="Sensor data timestamp">
                <div class="sensor-timestamp-label">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="sensor-icon">
                        <circle cx="12" cy="12" r="3" fill="currentColor"/>
                        <path d="M6.34 6.34a8 8 0 0 0 0 11.32" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M17.66 6.34a8 8 0 0 1 0 11.32" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M3.52 3.52a13 13 0 0 0 0 16.97" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.5"/>
                        <path d="M20.48 3.52a13 13 0 0 1 0 16.97" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.5"/>
                    </svg>Last Sensor Reading
                </div>
                <div class="sensor-timestamp-value">
                    <span id="sensor-date">--/--/----</span>
                    &nbsp;
                    <span id="sensor-time">--:--:--</span>
                </div>
            </div>

            <!-- Threshold Info -->
            <div class="threshold-info" aria-label="Overheat temperature threshold">
                <span>MAX THRESHOLD</span>
                <span class="threshold-val">27.0°C</span>
            </div>
        </section>

        <!-- ── RIGHT TOP: Dual Clock Panel ── -->
        <section class="clocks-panel" aria-label="WIB and WITA digital clocks">

            <!-- WIB Clock -->
            <article class="clock-card" aria-label="WIB Clock (Western Indonesia Time)">
                <p class="clock-timezone">UTC+7</p>
                <p class="clock-region">Western Indonesia Time</p>
                <div class="clock-separator" aria-hidden="true"></div>
                <div
                    id="wib-time"
                    class="clock-time"
                    aria-live="polite"
                    aria-label="WIB Clock"
                >00:00:00</div>
                <p class="clock-label">WIB</p>
                <div id="wib-period" class="region-marquee" aria-label="Kota operasional WIB: Tangerang, Surabaya, Medan, Kertajati" role="marquee">
                    <div class="region-marquee-track">
                        <span class="region-marquee-item">Tangerang • Surabaya • Medan • Kertajati</span>
                        <span class="region-marquee-item" aria-hidden="true">Tangerang • Surabaya • Medan • Kertajati</span>
                    </div>
                </div>
            </article>

            <!-- WITA Clock -->
            <article class="clock-card" aria-label="WITA Clock (Central Indonesia Time)">
                <p class="clock-timezone">UTC+8</p>
                <p class="clock-region">Central Indonesia Time</p>
                <div class="clock-separator" aria-hidden="true"></div>
                <div
                    id="wit-time"
                    class="clock-time"
                    aria-live="polite"
                    aria-label="WITA Clock"
                >00:00:00</div>
                <p class="clock-label">WITA</p>
                <div id="wit-period" class="region-marquee" aria-label="Kota operasional WITA: Denpasar, Makassar, Manado" role="marquee">
                    <div class="region-marquee-track">
                        <span class="region-marquee-item">Denpasar • Makassar • Manado</span>
                        <span class="region-marquee-item" aria-hidden="true">Denpasar • Makassar • Manado</span>
                    </div>
                </div>
            </article>

        </section>

        <!-- ── RIGHT BOTTOM: Live Chart Panel ── -->
        <section class="card chart-panel" aria-label="Live temperature trend chart">
            <div class="chart-header">
                <div class="chart-title">
                    <span class="chart-title-dot" aria-hidden="true"></span>
                    LIVE TEMPERATURE TREND
                </div>
                <div id="chart-meta" class="chart-meta" aria-live="polite">--/--/----</div>
            </div>
            <div class="chart-pane">
                <canvas id="temp-chart" role="img" aria-label="Live temperature chart Chart.js"></canvas>
            </div>
        </section>

    </div><!-- /.main-grid -->

</main><!-- /.dashboard-wrapper -->

<!-- ═══ AUTO-REFRESH TOAST ═══════════════════════════════════════════════
     Hidden by default (no "visible" class). Shown briefly by script.js
     right before the page reloads due to a detected file update, so
     anyone watching the TV knows it's an intentional update, not an error. -->
<div id="update-toast" class="update-toast" role="status" aria-live="polite">
    <span class="update-toast-dot" aria-hidden="true"></span>
    Updating dashboard...
</div>

<!-- Dashboard script (loaded after DOM; Chart.js loaded with defer above) -->
<!-- Cache-busting: sama seperti style.css di atas -->
<script src="script.js?v=<?php echo @filemtime(__DIR__ . '/script.js') ?: time(); ?>" defer></script>

</body>
</html>