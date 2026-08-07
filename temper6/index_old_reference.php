<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Server CGK</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg: #0f172a; --card: #1e293b; --cyan: #00f2ff; --red: #ff4d4d; --green: #22c55e;
        }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg); color: white;
            margin: 0; padding: 20px;
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh;
        }
        .dashboard-container {
            display: grid;
            grid-template-columns: 300px 1fr; /* Kolom kiri tetap, kanan fleksibel */
            gap: 20px;
            width: 100%;
            max-width: 1100px;
            align-items: stretch;
        }
        .card {
            background: var(--card);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            padding: 20px;
        }
        /* Penyesuaian Sisi Kiri */
        .info-pane {
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        #dateTime {
            font-size: 1.1rem;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 10px;
        }
        .temp-val {
            font-size: 4rem;
            font-weight: 850;
            color: var(--cyan);
            line-height: 1;
            margin: 15px 0;
        }
        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 1px;
        }
        /* Penyesuaian Sisi Kanan (Grafik) */
        .chart-pane {
            position: relative;
            height: 300px; /* Mengunci tinggi agar tidak terlalu lebar ke bawah */
        }
        .chart-header {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }
        .blink { animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }

        @media (max-width: 850px) {
            .dashboard-container { grid-template-columns: 1fr; }
            .chart-pane { height: 250px; }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="card info-pane">
        <div style="font-size: 0.7rem; letter-spacing: 2px; color: #475569; margin-bottom: 15px;">SERVER ROOM CGK</div>
        <div id="dateTime">00:00:00</div>
        <div id="tempVal" class="temp-val">--°C</div>
        <div>
            <div id="status" class="status-pill" style="background: rgba(255,255,255,0.05);">SCANNING</div>
        </div>
        <div style="margin-top: 20px; font-size: 0.7rem; color: #475569;">
            MAX THRESHOLD: 27.0°C
        </div>
    </div>

    <div class="card">
        <div class="chart-header">
            <span>LIVE TEMPERATURE TREND</span>
            <span id="dateLabel">--/--/----</span>
        </div>
        <div class="chart-pane">
            <canvas id="tempChart"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('tempChart').getContext('2d');
    const tempChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                data: [],
                borderColor: '#00f2ff',
                backgroundColor: 'rgba(0, 242, 255, 0.05)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 0, // Sembunyikan titik agar lebih bersih
                pointHitRadius: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // Penting agar mengikuti tinggi container
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    grid: { color: 'rgba(255,255,255,0.03)', drawBorder: false },
                    ticks: { color: '#475569', font: { size: 10 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#475569', font: { size: 10 }, maxRotation: 0 }
                }
            }
        }
    });

    async function updateMonitor() {
        try {
            const res = await fetch('data_fetcher.php');
            const data = await res.json();
            if(data.error) return;

            const temp = data.temp;
            const time = data.time;

            // Update UI
            document.getElementById('tempVal').innerText = temp.toFixed(1) + '°C';
            document.getElementById('dateTime').innerText = time;
            document.getElementById('dateLabel').innerText = data.date;

            // Update Chart
            if (tempChart.data.labels.length > 15) {
                tempChart.data.labels.shift();
                tempChart.data.datasets[0].data.shift();
            }
            tempChart.data.labels.push(time);
            tempChart.data.datasets[0].data.push(temp);
            tempChart.update('none'); // Update tanpa animasi berat

            // Overheat Logic
            const status = document.getElementById('status');
            const valDisplay = document.getElementById('tempVal');
            
            if (temp >= 27) {
                valDisplay.style.color = 'var(--red)';
                status.innerText = 'OVERHEAT';
                status.style.color = 'var(--red)';
                status.style.background = 'rgba(255, 77, 77, 0.1)';
                status.classList.add('blink');
                tempChart.data.datasets[0].borderColor = '#ff4d4d';
            } else {
                valDisplay.style.color = 'var(--cyan)';
                status.innerText = 'NORMAL';
                status.style.color = 'var(--green)';
                status.style.background = 'rgba(34, 197, 94, 0.1)';
                status.classList.remove('blink');
                tempChart.data.datasets[0].borderColor = '#00f2ff';
            }
        } catch (e) {}
    }

    setInterval(updateMonitor, 10000);
    updateMonitor();
</script>

</body>
</html>