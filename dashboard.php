<?php
session_start();
// Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION['role']; // 'admin' atau 'user'
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Smart Watering</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .gauge-needle { transition: transform 0.7s ease-in-out; transform-origin: 100px 90px; }
        .gauge-arc { transition: stroke-dasharray 0.7s ease-in-out; }
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-blue-50 to-teal-50 p-4 md:p-6 font-sans">

    <div class="max-w-7xl mx-auto">
        
        <div class="bg-white rounded-2xl shadow-xl p-4 mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <i data-lucide="droplets" class="text-blue-600 w-8 h-8"></i>
                    Smart Watering System
                </h1>
                <p class="text-gray-600 mt-1 text-sm">Dashboard Monitoring & Kontrol Pompa</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold uppercase text-gray-700"><?= $username ?></p>
                    <p class="text-xs text-gray-500 uppercase"><?= $role ?></p>
                </div>
                <div id="conn-badge" class="flex items-center gap-2 px-4 py-2 rounded-full bg-yellow-100 text-yellow-700">
                    <i data-lucide="wifi" class="w-5 h-5"></i>
                    <span class="text-sm font-semibold" id="conn-text">Connecting...</span>
                </div>
                <a href="logout.php" class="flex items-center gap-2 text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 px-4 py-2 rounded-full transition hover:bg-red-100">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            
            <div class="lg:col-span-3 bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Monitoring Real-time</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl border border-blue-100">
                        <div class="relative w-48 h-24">
                            <svg viewBox="0 0 200 100" class="w-full h-full">
                                <path d="M 20 90 A 80 80 0 0 1 180 90" fill="none" stroke="#e5e7eb" stroke-width="12" stroke-linecap="round"/>
                                <path id="gauge-arc-h" class="gauge-arc" d="M 20 90 A 80 80 0 0 1 180 90" fill="none" stroke="#3b82f6" stroke-width="12" stroke-linecap="round" stroke-dasharray="0 251.2"/>
                                <circle cx="100" cy="90" r="8" fill="#3b82f6" />
                                <line id="gauge-needle-h" class="gauge-needle" x1="100" y1="90" x2="100" y2="20" stroke="#3b82f6" stroke-width="3" stroke-linecap="round" transform="rotate(-90)" />
                            </svg>
                            <div class="absolute inset-0 flex items-end justify-center pb-2">
                                <div class="text-3xl font-bold text-blue-600"><span id="val-humid">0</span>%</div>
                            </div>
                        </div>
                        <div class="mt-2 font-semibold text-gray-700">Kelembapan Tanah</div>
                        <div class="mt-4"><span id="badge-humid" class="px-4 py-1 text-sm font-bold rounded-full bg-gray-100 text-gray-500 animate-pulse">Loading...</span></div>
                    </div>

                    <div class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-xl border border-orange-100">
                        <div class="relative w-48 h-24">
                            <svg viewBox="0 0 200 100" class="w-full h-full">
                                <path d="M 20 90 A 80 80 0 0 1 180 90" fill="none" stroke="#e5e7eb" stroke-width="12" stroke-linecap="round"/>
                                <path id="gauge-arc-t" class="gauge-arc" d="M 20 90 A 80 80 0 0 1 180 90" fill="none" stroke="#f97316" stroke-width="12" stroke-linecap="round" stroke-dasharray="0 251.2"/>
                                <circle cx="100" cy="90" r="8" fill="#f97316" />
                                <line id="gauge-needle-t" class="gauge-needle" x1="100" y1="90" x2="100" y2="20" stroke="#f97316" stroke-width="3" stroke-linecap="round" transform="rotate(-90)" />
                            </svg>
                            <div class="absolute inset-0 flex items-end justify-center pb-2">
                                <div class="text-3xl font-bold text-orange-600"><span id="val-temp">0</span>°C</div>
                            </div>
                        </div>
                        <div class="mt-2 font-semibold text-gray-700">Suhu Greenhouse</div>
                        <div class="mt-4"><span id="badge-temp" class="px-4 py-1 text-sm font-bold rounded-full bg-gray-100 text-gray-500 animate-pulse">Loading...</span></div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Status Kelembapan</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="flex flex-col items-center"><div id="led-kering" class="w-16 h-16 rounded-full mb-3 bg-gray-300 border-4 border-gray-100 transition-all duration-300"></div><span class="text-sm font-bold">KERING</span></div>
                    <div class="flex flex-col items-center"><div id="led-normal" class="w-16 h-16 rounded-full mb-3 bg-gray-300 border-4 border-gray-100 transition-all duration-300"></div><span class="text-sm font-bold">NORMAL</span></div>
                    <div class="flex flex-col items-center"><div id="led-basah" class="w-16 h-16 rounded-full mb-3 bg-gray-300 border-4 border-gray-100 transition-all duration-300"></div><span class="text-sm font-bold">BASAH</span></div>
                </div>
                <div class="bg-gradient-to-r from-blue-50 to-teal-50 rounded-xl p-6 mb-4 border border-blue-100 text-center">
                    <div class="text-6xl font-bold text-blue-600 mb-2"><span id="big-val-humid">0</span>%</div>
                    <div id="big-label-status" class="text-lg font-bold uppercase text-gray-500 tracking-wider">Loading...</div>
                </div>
                <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <span>Update Terakhir: <span id="last-update" class="font-semibold text-gray-700">-</span></span>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6 h-fit">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Pompa Air</h2>
                    <i data-lucide="power" class="text-gray-400 w-6 h-6"></i>
                </div>

                <div class="text-center mb-6">
                    <div id="pump-indicator" class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-4 transition-all bg-gray-100">
                        <i data-lucide="power" id="pump-indicator-icon" class="text-gray-400 w-12 h-12"></i>
                    </div>
                    <p id="pump-status-text" class="text-2xl font-bold mb-1 text-gray-600">MATI</p>
                </div>

                <div id="auto-info-box" class="bg-blue-50 p-4 rounded-xl mb-6 border border-blue-100 transition-all" style="display: block;">
                    <p class="text-sm font-bold text-blue-900 mb-3 flex items-center gap-2">
                        <i data-lucide="cpu" class="w-4 h-4"></i> Logika Otomatis:
                    </p>
                    <div class="space-y-2 text-xs text-blue-800">
                        <div class="flex justify-between border-b border-blue-200 pb-1"><span>• Kering</span><span class="font-bold">10 detik</span></div>
                        <div class="flex justify-between border-b border-blue-200 pb-1"><span>• Normal</span><span class="font-bold">5 detik</span></div>
                        <div class="flex justify-between"><span>• Basah</span><span class="font-bold text-red-500">Mati</span></div>
                    </div>
                </div>

                <?php if($role == 'admin'): ?>
                    <div id="manual-controls" class="grid grid-cols-2 gap-3 mb-6 transition-all" style="display: none;">
                        <button onclick="controlPump('on')" class="py-3 px-4 rounded-xl font-bold text-sm bg-green-500 hover:bg-green-600 text-white shadow-md active:scale-95 flex flex-col items-center gap-1">
                            <i data-lucide="zap" class="w-5 h-5"></i> NYALAKAN
                        </button>
                        <button onclick="controlPump('off')" class="py-3 px-4 rounded-xl font-bold text-sm bg-red-500 hover:bg-red-600 text-white shadow-md active:scale-95 flex flex-col items-center gap-1">
                            <i data-lucide="power-off" class="w-5 h-5"></i> MATIKAN
                        </button>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <span class="font-bold text-gray-700 text-sm">Mode Manual</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="chk-mode" class="sr-only peer" onchange="toggleMode()">
                            <div class="w-12 h-7 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                <?php else: ?>
                    <div class="bg-yellow-50 text-yellow-800 p-3 rounded-xl text-center text-sm border border-yellow-200">
                        <i data-lucide="lock" class="w-4 h-4 inline mb-1"></i> Akses Kontrol Terbatas
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <h2 class="text-xl font-bold text-gray-800">Grafik Monitoring Real-time</h2>
                <div class="flex gap-4 text-sm bg-gray-50 px-4 py-2 rounded-lg">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 bg-blue-500 rounded-full ring-2 ring-blue-200"></span> <span class="font-medium text-gray-700">Kelembapan</span></div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 bg-orange-500 rounded-full ring-2 ring-orange-200"></span> <span class="font-medium text-gray-700">Suhu</span></div>
                </div>
            </div>
            <div class="h-[350px] w-full"><canvas id="myChart"></canvas></div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-6 border-t border-gray-100 text-center">
                <div><p class="text-gray-500 text-xs font-bold uppercase mb-1">Kelembapan Saat Ini</p><p id="stat-humid" class="text-3xl font-bold text-blue-600">--%</p></div>
                <div><p class="text-gray-500 text-xs font-bold uppercase mb-1">Suhu Saat Ini</p><p id="stat-temp" class="text-3xl font-bold text-orange-500">--°C</p></div>
                <div><p class="text-gray-500 text-xs font-bold uppercase mb-1">Rata-rata Kelembapan</p><p id="avg-humid" class="text-3xl font-bold text-blue-600">--%</p></div>
                <div><p class="text-gray-500 text-xs font-bold uppercase mb-1">Rata-rata Suhu</p><p id="avg-temp" class="text-3xl font-bold text-orange-500">--°C</p></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">Riwayat Data Sensor</h2>
                <button onclick="fetchData()" class="text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i> Refresh
                </button>
            </div>
            <div class="overflow-hidden border border-gray-200 rounded-xl">
                <div class="max-h-96 overflow-y-auto custom-scrollbar">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 sticky top-0 z-10 shadow-sm">
                            <tr>
                                <th class="px-6 py-3 font-bold">ID</th>
                                <th class="px-6 py-3 font-bold">Waktu</th>
                                <th class="px-6 py-3 font-bold">Kelembapan</th>
                                <th class="px-6 py-3 font-bold">Suhu</th>
                                <th class="px-6 py-3 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody id="table-body" class="divide-y divide-gray-100">
                            <tr><td colspan="5" class="text-center py-8 text-gray-400">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        const apiBase = 'api_web.php';
        const isAdmin = <?= $role == 'admin' ? 'true' : 'false' ?>;
        let isManual = false;
        let myChart;

        // --- 1. CHART INIT ---
        function initChart() {
            const ctx = document.getElementById('myChart').getContext('2d');
            const gradientHumid = ctx.createLinearGradient(0, 0, 0, 400);
            gradientHumid.addColorStop(0, 'rgba(59, 130, 246, 0.2)'); gradientHumid.addColorStop(1, 'rgba(59, 130, 246, 0)');
            const gradientTemp = ctx.createLinearGradient(0, 0, 0, 400);
            gradientTemp.addColorStop(0, 'rgba(249, 115, 22, 0.2)'); gradientTemp.addColorStop(1, 'rgba(249, 115, 22, 0)');

            myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [
                        { label: 'Kelembapan', data: [], borderColor: '#3b82f6', backgroundColor: gradientHumid, borderWidth: 3, pointRadius: 4, tension: 0.3, fill: true },
                        { label: 'Suhu', data: [], borderColor: '#f97316', backgroundColor: gradientTemp, borderWidth: 3, pointRadius: 4, tension: 0.3, fill: true }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, max: 100, grid: { borderDash: [5, 5] } }, x: { grid: { display: false } } }
                }
            });
        }

        // --- 2. LOGIKA UI (MODE MANUAL FIXED) ---
        function updateModeUI(mode) {
            if (!isAdmin) return;
            isManual = (mode === 'manual');
            const chk = document.getElementById('chk-mode');
            const autoBox = document.getElementById('auto-info-box');
            const manualBtns = document.getElementById('manual-controls');

            if(chk) chk.checked = isManual;

            // Menggunakan style.display untuk memastikan elemen benar-benar hilang/muncul
            if (isManual) {
                autoBox.style.display = 'none';         // Sembunyikan Info Auto
                manualBtns.style.display = 'grid';      // Tampilkan Tombol Manual
            } else {
                autoBox.style.display = 'block';        // Tampilkan Info Auto
                manualBtns.style.display = 'none';      // Sembunyikan Tombol Manual
            }
        }

        function updatePumpUI(isOn) {
            const ind = document.getElementById('pump-indicator');
            const icon = document.getElementById('pump-indicator-icon');
            const text = document.getElementById('pump-status-text');
            if (isOn) {
                ind.className = "inline-flex items-center justify-center w-24 h-24 rounded-full mb-4 transition-all bg-green-100 shadow-lg shadow-green-500/30 animate-bounce-slow";
                icon.classList.replace('text-gray-400', 'text-green-600');
                text.innerText = "MENYALA"; text.className = "text-2xl font-bold mb-1 text-green-600";
            } else {
                ind.className = "inline-flex items-center justify-center w-24 h-24 rounded-full mb-4 transition-all bg-gray-100";
                icon.classList.replace('text-green-600', 'text-gray-400');
                text.innerText = "MATI"; text.className = "text-2xl font-bold mb-1 text-gray-600";
            }
        }

        function updateGauge(type, val, max) {
            const angle = ((val / max) * 180) - 90;
            const dash = ((val / max) * 100 / 100) * 251.2;
            document.getElementById(`gauge-needle-${type}`).setAttribute('transform', `rotate(${angle} 100 90)`);
            document.getElementById(`gauge-arc-${type}`).setAttribute('stroke-dasharray', `${dash} 251.2`);
            document.getElementById(`val-${type === 'h' ? 'humid' : 'temp'}`).innerText = val;
        }

        function updateStatusBadges(humid, temp) {
            const hBadge = document.getElementById('badge-humid');
            hBadge.innerText = humid < 40 ? "KERING" : (humid >= 70 ? "BASAH" : "NORMAL");
            hBadge.className = `inline-flex px-4 py-1 text-sm font-bold rounded-full ${humid < 40 ? "bg-red-100 text-red-700" : (humid >= 70 ? "bg-blue-100 text-blue-700" : "bg-yellow-100 text-yellow-700")}`;
            
            const tBadge = document.getElementById('badge-temp');
            tBadge.innerText = temp > 32 ? "PANAS" : "NORMAL";
            tBadge.className = `inline-flex px-4 py-1 text-sm font-bold rounded-full ${temp > 32 ? "bg-red-100 text-red-700" : "bg-green-100 text-green-700"}`;
        }

        function updateLEDs(status) {
            const base = "w-16 h-16 rounded-full mb-3 transition-all duration-300 border-4 border-gray-100 ";
            document.getElementById('led-kering').className = base + (status === 'kering' ? 'bg-red-500 shadow-lg animate-pulse' : 'bg-gray-300');
            document.getElementById('led-normal').className = base + (status === 'normal' ? 'bg-yellow-500 shadow-lg animate-pulse' : 'bg-gray-300');
            document.getElementById('led-basah').className = base + (status === 'basah' ? 'bg-blue-500 shadow-lg animate-pulse' : 'bg-gray-300');
            
            const label = document.getElementById('big-label-status');
            label.innerText = status;
            label.className = `text-lg font-bold uppercase tracking-wider ${status === 'kering' ? 'text-red-600' : (status === 'normal' ? 'text-yellow-600' : 'text-blue-600')}`;
        }

        // --- 3. FETCH DATA ---
        async function fetchData() {
            try {
                const res = await fetch(apiBase + '?action=get_latest');
                const json = await res.json();
                if (!json.sensor) return;

                // UI
                updateGauge('h', json.sensor.kelembapan, 100);
                updateGauge('t', json.sensor.suhu, 50);
                document.getElementById('big-val-humid').innerText = json.sensor.kelembapan;
                document.getElementById('bar-humid').style.width = `${json.sensor.kelembapan}%`;
                document.getElementById('last-update').innerText = json.sensor.waktu;

                updateStatusBadges(json.sensor.kelembapan, json.sensor.suhu);
                updateLEDs(json.sensor.status);
                updatePumpUI(json.pump_is_on);
                
                // UPDATE MODE (Agar sinkron jika diubah dari tempat lain)
                // Kita hanya update jika user tidak sedang berinteraksi, 
                // tapi karena ini interval, kita update saja.
                updateModeUI(json.control.mode);

                // Stats
                document.getElementById('stat-humid').innerText = json.sensor.kelembapan + "%";
                document.getElementById('stat-temp').innerText = json.sensor.suhu + "°C";
                const hArr = json.history.map(d => d.kelembapan);
                const tArr = json.history.map(d => d.suhu);
                const avgH = Math.round(hArr.reduce((a,b)=>a+parseFloat(b),0)/hArr.length)||0;
                const avgT = Math.round(tArr.reduce((a,b)=>a+parseFloat(b),0)/tArr.length)||0;
                document.getElementById('avg-humid').innerText = avgH + "%";
                document.getElementById('avg-temp').innerText = avgT + "°C";

                // Chart
                const labels = json.history.map(d => {
                    const parts = d.waktu.split(' ');
                    const dateP = parts[0].split('-'); 
                    const timeP = parts[1].split(':'); 
                    return [`${timeP[0]}.${timeP[1]}`, `${dateP[2]}/${dateP[1]}`]; 
                });
                myChart.data.labels = labels;
                myChart.data.datasets[0].data = hArr;
                myChart.data.datasets[1].data = tArr;
                myChart.update();

                // Table
                const tbody = document.getElementById('table-body');
                tbody.innerHTML = '';
                [...json.history].reverse().forEach(row => {
                    let clr = row.status === 'kering' ? 'text-red-600 bg-red-50' : (row.status === 'normal' ? 'text-yellow-600 bg-yellow-50' : 'text-blue-600 bg-blue-50');
                    tbody.innerHTML += `<tr class="bg-white border-b border-gray-50 hover:bg-blue-50/50 transition"><td class="px-6 py-4 font-medium text-gray-900">#${row.id}</td><td class="px-6 py-4 text-gray-500 font-mono">${row.waktu}</td><td class="px-6 py-4 font-bold text-blue-600">${row.kelembapan}%</td><td class="px-6 py-4 font-bold text-orange-500">${row.suhu}°C</td><td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-bold uppercase ${clr}">${row.status}</span></td></tr>`;
                });

                document.getElementById('conn-badge').className = "flex items-center gap-2 px-4 py-2 rounded-full bg-green-100 text-green-700";
                document.getElementById('conn-text').innerText = "Online";
            } catch (e) { console.error(e); }
        }

        async function toggleMode() {
            if (!isAdmin) return;
            const newMode = isManual ? 'auto' : 'manual';
            const fd = new FormData(); fd.append('mode', newMode);
            
            // Optimistic UI Update (Langsung ubah tampilan sebelum server respon)
            updateModeUI(newMode);
            
            await fetch(apiBase + '?action=toggle_mode', { method: 'POST', body: fd });
            fetchData();
        }

        async function controlPump(state) {
            if (!isAdmin || !isManual) return;
            const fd = new FormData(); fd.append('state', state);
            await fetch(apiBase + '?action=toggle_pump', { method: 'POST', body: fd });
            fetchData();
        }

        initChart();
        setInterval(fetchData, 2000);
        fetchData();
    </script>
</body>
</html>