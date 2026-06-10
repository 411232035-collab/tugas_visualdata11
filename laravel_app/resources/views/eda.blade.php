<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasher Analytics | Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            color-scheme: dark;
            --bg: #050816;
            --panel: rgba(12, 17, 34, 0.88);
            --panel-light: rgba(20, 27, 54, 0.9);
            --border: rgba(255, 255, 255, 0.06);
            --text: #f8fafc;
            --muted: #a1a8c0;
            --accent: #7c3aed;
            --accent-soft: rgba(124, 58, 237, 0.16);
            --success: #22c55e;
            --info: #38bdf8;
            --warning: #f59e0b;
            --danger: #fb7185;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.16), transparent 20%),
                        linear-gradient(180deg, #050816 0%, #081126 100%);
            color: var(--text);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .app-shell { min-height: 100vh; display: flex; }
        .sidebar {
            width: 300px;
            background: linear-gradient(180deg, rgba(10, 14, 31, 1), rgba(12, 18, 40, 1));
            border-right: 1px solid var(--border);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .logo { font-size: 1.45rem; font-weight: 700; color: var(--accent); letter-spacing: 0.08em; }
        .sidebar p { color: var(--muted); line-height: 1.7; }
        .section-title { color: var(--muted); text-transform: uppercase; letter-spacing: 0.2em; font-size: 0.7rem; margin-bottom: 0.9rem; }
        .nav-link-custom {
            display: flex; align-items: center; gap: 0.9rem;
            padding: 0.95rem 1rem; border-radius: 18px;
            color: var(--text); text-decoration: none; transition: transform .2s ease, background .2s ease;
        }
        .nav-link-custom:hover,
        .nav-link-custom.active { background: rgba(124, 58, 237, 0.14); transform: translateX(2px); }
        .nav-icon { width: 38px; height: 38px; display: grid; place-items: center; background: rgba(255,255,255,0.06); border-radius: 14px; }
        .profile-card { margin-top: auto; padding: 1.2rem; border-radius: 26px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06); }
        .profile-card div:first-child { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; }
        .profile-card .avatar { width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(135deg, #6366f1, #22c55e); }
        .profile-card strong { display: block; font-size: 0.95rem; }
        .badge-pill { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 999px; border: 1px solid rgba(255,255,255,0.08); font-size: 0.78rem; background: rgba(255,255,255,0.04); }
        .badge-pill.green { color: var(--success); }
        .badge-pill.blue { color: var(--info); }
        .badge-pill.purple { color: var(--accent); }
        .main-panel { flex: 1; padding: 2rem; }
        .hero { position: relative; overflow: hidden; padding: 2rem; border-radius: 32px; background: linear-gradient(135deg, rgba(124, 58, 237, 0.22), rgba(56, 189, 248, 0.08)); border: 1px solid rgba(255,255,255,0.08); }
        .hero::before { content: ''; position: absolute; inset: -24px; background: radial-gradient(circle at top right, rgba(124, 58, 237, 0.18), transparent 32%); pointer-events: none; }
        .hero::after { content: ''; position: absolute; inset: -24px; background: radial-gradient(circle at bottom left, rgba(56, 189, 248, 0.18), transparent 32%); pointer-events: none; }
        .hero-content { position: relative; z-index: 1; }
        .hero h1 { font-size: clamp(2rem, 2.7vw, 3rem); margin-bottom: 0.8rem; line-height: 1.05; }
        .hero p { max-width: 580px; color: var(--muted); margin-bottom: 1.5rem; }
        .hero-buttons { display: flex; flex-wrap: wrap; gap: 0.85rem; }
        .btn-primary { background: linear-gradient(135deg, #7c3aed, #38bdf8); border: none; }
        .btn-outline-light { color: var(--text); border-color: rgba(255,255,255,0.18); }
        .dashboard-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; margin-top: 1.75rem; }
        .dashboard-row .overview-card { padding: 1.6rem; border-radius: 28px; background: var(--panel); border: 1px solid var(--border); box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02); }
        .overview-card .label { color: var(--muted); letter-spacing: 0.12em; font-size: 0.78rem; text-transform: uppercase; margin-bottom: 0.8rem; }
        .overview-card .value { font-size: 2rem; font-weight: 700; margin-bottom: 0.4rem; }
        .overview-card .ratio { color: var(--success); font-weight: 600; }
        .split-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem; margin-top: 1.75rem; }
        .chart-card { border-radius: 32px; padding: 1.5rem; background: var(--panel); border: 1px solid var(--border); box-shadow: 0 20px 50px rgba(4, 8, 22, 0.18); }
        .chart-card header { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.3rem; }
        .chart-card h5 { margin: 0; font-size: 1.05rem; }
        .chart-card p { margin: 0; color: var(--muted); font-size: 0.92rem; }
        .chart-footer { display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 1.2rem; }
        .metric-pill { padding: 0.8rem 1rem; border-radius: 20px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); display: inline-flex; flex-direction: column; gap: 0.25rem; }
        .metric-pill strong { display: block; font-size: 1rem; }
        .metric-pill small { color: var(--muted); }
        .table-card { border-radius: 32px; background: var(--panel); border: 1px solid var(--border); padding: 1.5rem; }
        .table-card .table-responsive { overflow: auto; }
        .table-card table { width: 100%; text-align: left; border-collapse: collapse; }
        .table-card th, .table-card td { padding: 1rem 0.85rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .table-card th { color: var(--muted); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.12em; }
        .table-card tbody tr:hover { background: rgba(255,255,255,0.03); }
        .status { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
        .status-good { background: rgba(34, 197, 94, 0.16); color: #86efac; }
        .status-warning { background: rgba(251, 191, 36, 0.16); color: #facc15; }
        .status-bad { background: rgba(251, 113, 133, 0.16); color: #fb7185; }
        @media (max-width: 1199px) {
            .dashboard-row { grid-template-columns: 1fr; }
            .split-grid { grid-template-columns: 1fr; }
            .sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; border-right: none; border-bottom: 1px solid var(--border); padding-bottom: 1rem; }
            .main-panel { padding: 1.5rem; }
        }
        @media (max-width: 767px) {
            .app-shell { flex-direction: column; }
            .sidebar { order: 2; }
            .main-panel { order: 1; padding: 1rem; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <div class="logo">Dasher</div>
                <p>Dashboard analitik terintegrasi untuk performa mahasiswa, outlier, dan ringkasan insight.</p>
            </div>
            <div>
                <div class="section-title">Menu</div>
                <a href="{{ route('praktikum.eda') }}" class="nav-link-custom active"><span class="nav-icon">🏠</span> Dashboard</a>
                <a href="{{ route('praktikum.analysis') }}" class="nav-link-custom"><span class="nav-icon">📊</span> Analisis</a>
                <a href="{{ route('praktikum.eda') }}#report" class="nav-link-custom"><span class="nav-icon">🧾</span> Laporan</a>
                <a href="{{ route('praktikum.eda') }}#settings" class="nav-link-custom"><span class="nav-icon">⚙️</span> Pengaturan</a>
            </div>
            <div class="profile-card">
                <div>
                    <div class="avatar"></div>
                    <div>
                        <strong>Jitu Chauhan</strong>
                        <span class="text-muted">Free Version · 1 Month</span>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge-pill blue">Online</span>
                    <span class="badge-pill green">Analytics</span>
                </div>
            </div>
        </aside>

        <main class="main-panel">
            <section class="hero">
                <div class="hero-content">
                    <div class="badge-pill purple">Hello Ana,</div>
                    <h1>Dashboard EDA Mahasiswa yang Elegan dan Informatif</h1>
                    <p>Lihat ringkasan performa kelas secara visual, temukan outlier, dan ambil keputusan cepat dengan tampilan modern.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('praktikum.analysis') }}" class="btn btn-primary">Mulai Analisis</a>
                        <a href="{{ route('praktikum.report.download') }}" class="btn btn-outline-light">Unduh Laporan</a>
                    </div>
                </div>
            </section>

            <div class="dashboard-row">
                <div class="overview-card">
                    <div class="label">Total Data</div>
                    <div class="value">{{ $dataset->count() }}</div>
                    <div class="ratio">Jumlah baris data mahasiswa saat ini</div>
                </div>
                <div class="overview-card">
                    <div class="label">Rata-rata Skor</div>
                    <div class="value">{{ $avgScore }}</div>
                    <div class="ratio">Performa ujian rata-rata</div>
                </div>
                <div class="overview-card">
                    <div class="label">Rata-rata Kehadiran</div>
                    <div class="value">{{ $avgAttendance }}%</div>
                    <div class="ratio">Kehadiran kelas secara umum</div>
                </div>
            </div>

            <div class="split-grid">
                <section class="chart-card">
                    <header>
                        <div>
                            <h5>Performance Segment</h5>
                            <p>Tingkatkan pemahaman dengan distribusi kategori skor siswa.</p>
                        </div>
                        <div class="chart-actions">
                            <span class="legend-key"><span class="legend-bullet" style="background:#22c55e"></span> High Performer</span>
                            <span class="legend-key"><span class="legend-bullet" style="background:#38bdf8"></span> Average</span>
                            <span class="legend-key"><span class="legend-bullet" style="background:#fb7185"></span> At Risk</span>
                        </div>
                    </header>
                    <div class="flex-grow-1" style="min-height: 380px;">
                        <canvas id="performanceBar"></canvas>
                    </div>
                    <div class="chart-footer">
                        <div class="metric-pill">
                            <strong>{{ $outliers->count() }}</strong>
                            <small>Outlier terdeteksi</small>
                        </div>
                        <div class="metric-pill">
                            <strong>{{ $categoryCounts['Lancar'] ?? 0 }}</strong>
                            <small>Mahasiswa lancar</small>
                        </div>
                        <div class="metric-pill">
                            <strong>{{ $categoryCounts['Kurang Fokus'] ?? 0 }}</strong>
                            <small>Perlu perhatian</small>
                        </div>
                    </div>
                </section>

                <section class="chart-card">
                    <header>
                        <div>
                            <h5>Distribusi Kategori</h5>
                            <p>Proporsi kategori mahasiswa dalam dataset.</p>
                        </div>
                    </header>
                    <div class="flex-grow-1 d-flex justify-content-center align-items-center" style="min-height: 380px;">
                        <canvas id="categoryDonut" style="max-width: 260px;"></canvas>
                    </div>
                </section>
            </div>

            <section id="report" class="table-card mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5>Outlier Teratas</h5>
                        <p class="text-muted mb-0">Data mahasiswa dengan nilai atau jam belajar yang tidak seimbang.</p>
                    </div>
                    <a href="{{ route('praktikum.report.download') }}" class="btn btn-outline-light">Download CSV</a>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Jam Belajar</th>
                                <th>Skor</th>
                                <th>Absensi</th>
                                <th>Nilai Tugas</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topOutliers as $item)
                                <tr>
                                    <td>{{ $item->id_mahasiswa }}</td>
                                    <td>{{ $item->jam_belajar_per_minggu }} jam</td>
                                    <td>{{ $item->skor_ujian }}</td>
                                    <td>{{ $item->kehadiran_persen }}%</td>
                                    <td>{{ $item->nilai_tugas }}</td>
                                    <td><span class="status {{ $item->kategori == 'Lancar' ? 'status-good' : ($item->kategori == 'Kurang Fokus' ? 'status-bad' : 'status-warning') }}">{{ $item->kategori }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-muted">Tidak ada outlier data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="settings" class="chart-card mt-4">
                <header class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5>Insight Cepat</h5>
                        <p class="text-muted mb-0">Rangkuman metrik data saat ini untuk referensi cepat.</p>
                    </div>
                    <span class="badge-pill purple">Dashboard</span>
                </header>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="metric-pill" style="width:100%;">
                            <strong>{{ $dataset->count() }}</strong>
                            <small>Total Mahasiswa</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="metric-pill" style="width:100%;">
                            <strong>{{ $avgScore }}</strong>
                            <small>Skor Rata-rata</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="metric-pill" style="width:100%;">
                            <strong>{{ $avgAttendance }}%</strong>
                            <small>Kehadiran Rata-rata</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="metric-pill" style="width:100%;">
                            <strong>{{ $outliers->count() }}</strong>
                            <small>Total Outlier</small>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        const performanceSegments = @json($performanceSegments);
        const categoryCounts = @json($categoryCounts);

        const barCtx = document.getElementById('performanceBar').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(performanceSegments),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: Object.values(performanceSegments),
                    backgroundColor: ['#22c55e', '#38bdf8', '#fb7185'],
                    borderColor: ['#16a34a', '#0ea5e9', '#f43f5e'],
                    borderWidth: 1,
                    borderRadius: 12,
                    maxBarThickness: 54
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { color: '#cbd5e1' }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(148, 163, 184, 0.18)' } }
                },
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#111827', borderColor: '#334155', borderWidth: 1, titleColor: '#fff', bodyColor: '#e2e8f0' } }
            }
        });

        const donutCtx = document.getElementById('categoryDonut').getContext('2d');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(categoryCounts),
                datasets: [{ data: Object.values(categoryCounts), backgroundColor: ['#7c3aed', '#38bdf8', '#f97316', '#22c55e'], hoverOffset: 8, borderWidth: 0 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: '#cbd5e1' } } }
            }
        });
    </script>
</body>
</html>