<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasher Analytics | Halaman Analisis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            color-scheme: dark;
            --bg: #050816;
            --panel: rgba(12, 17, 34, 0.88);
            --border: rgba(255,255,255,0.06);
            --text: #f8fafc;
            --muted: #a1a8c0;
            --accent: #7c3aed;
            --success: #22c55e;
            --info: #38bdf8;
            --warning: #f59e0b;
            --danger: #fb7185;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 18%), linear-gradient(180deg, #050816 0%, #081126 100%);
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
        .section-title { color: var(--muted); text-transform: uppercase; letter-spacing: 0.2em; font-size: 0.7rem; margin-bottom: 0.9rem; }
        .nav-link-custom { display: flex; align-items: center; gap: 0.9rem; padding: 0.95rem 1rem; border-radius: 18px; color: var(--text); text-decoration: none; transition: transform .2s ease, background .2s ease; }
        .nav-link-custom:hover, .nav-link-custom.active { background: rgba(124, 58, 237, 0.14); transform: translateX(2px); }
        .nav-icon { width: 38px; height: 38px; display: grid; place-items: center; background: rgba(255,255,255,0.06); border-radius: 14px; }
        .profile-card { margin-top: auto; padding: 1.2rem; border-radius: 26px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06); }
        .avatar { width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(135deg, #6366f1, #22c55e); }
        .main-panel { flex: 1; padding: 2rem; }
        .hero { background: linear-gradient(135deg, rgba(124, 58, 237, 0.22), rgba(56, 189, 248, 0.08)); border-radius: 32px; padding: 2rem; border: 1px solid rgba(255,255,255,0.08); position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; inset: -24px; background: radial-gradient(circle at top right, rgba(124, 58, 237, 0.18), transparent 32%); pointer-events: none; }
        .hero::after { content: ''; position: absolute; inset: -24px; background: radial-gradient(circle at bottom left, rgba(56, 189, 248, 0.18), transparent 32%); pointer-events: none; }
        .hero-content { position: relative; z-index: 1; }
        .hero h1 { font-size: clamp(2rem, 2.7vw, 3rem); margin-bottom: 0.8rem; line-height: 1.05; }
        .hero p { max-width: 560px; color: var(--muted); margin-bottom: 1.5rem; }
        .hero-buttons { display: flex; flex-wrap: wrap; gap: 0.85rem; }
        .btn-primary { background: linear-gradient(135deg, #7c3aed, #38bdf8); border: none; }
        .btn-outline-light { color: var(--text); border-color: rgba(255,255,255,0.18); }
        .card-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-top: 1.5rem; }
        .feature-card, .chart-card, .table-card { background: var(--panel); border-radius: 28px; border: 1px solid var(--border); padding: 1.5rem; }
        .feature-card .label { color: var(--muted); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.12em; }
        .feature-card .value { font-size: 2rem; font-weight: 700; margin-top: 0.55rem; }
        .feature-card .note { color: var(--muted); margin-top: 0.65rem; font-size: 0.92rem; }
        .chart-card.large { min-height: 520px; }
        .chart-card header { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1rem; }
        .chart-card h5 { margin: 0; font-size: 1.05rem; }
        .chart-card p { margin: 0; color: var(--muted); font-size: 0.92rem; }
        .chart-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        .table-card table { width: 100%; border-collapse: collapse; }
        .table-card th, .table-card td { padding: 1rem 0.85rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .table-card th { color: var(--muted); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.12em; }
        .table-card tbody tr:hover { background: rgba(255,255,255,0.03); }
        .status { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
        .status-good { background: rgba(34, 197, 94, 0.16); color: #86efac; }
        .status-warning { background: rgba(251, 191, 36, 0.16); color: #facc15; }
        .status-bad { background: rgba(251, 113, 133, 0.16); color: #fb7185; }
        .badge-pill { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 999px; border: 1px solid rgba(255,255,255,0.08); font-size: 0.78rem; background: rgba(255,255,255,0.04); }
        .badge-pill.blue { color: var(--info); }
        .badge-pill.purple { color: var(--accent); }
        .badge-category { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .badge-category.success { background: rgba(34, 197, 94, 0.18); color: #86efac; }
        .badge-category.info { background: rgba(56, 189, 248, 0.18); color: #7dd3fc; }
        .badge-category.warning { background: rgba(251, 191, 36, 0.18); color: #fde68a; }
        .badge-category.danger { background: rgba(251, 113, 133, 0.18); color: #fecdd3; }
        .badge-category.secondary { background: rgba(147, 197, 253, 0.14); color: #c7d2fe; }
        .legend-key { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: var(--muted); }
        .legend-bullet { width: 10px; height: 10px; border-radius: 999px; display: inline-block; }
        .section-heading { display: flex; justify-content: space-between; flex-wrap: wrap; align-items: center; gap: 1rem; margin-bottom: 1.5rem; }
        @media (max-width: 1199px) {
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
                <p>Analisis terfokus berdasarkan kategori dengan filter dan unduh laporan.</p>
            </div>
            <div>
                <div class="section-title">Menu</div>
                <a href="{{ route('praktikum.eda') }}" class="nav-link-custom"><span class="nav-icon">🏠</span> Dashboard</a>
                <a href="{{ route('praktikum.analysis') }}" class="nav-link-custom active"><span class="nav-icon">📊</span> Analisis</a>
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
                    <span class="badge-pill purple">Analytics</span>
                </div>
            </div>
        </aside>

        <main class="main-panel">
            <section class="hero">
                <div class="hero-content">
                    <div class="badge-pill purple">Halaman Analisis</div>
                    <h1>Analisis Data Mahasiswa dengan Fokus Kategori</h1>
                    <p>Filter kategori, tinjau metrik utama, dan gunakan visualisasi untuk melihat performa secara cepat dan elegan.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('praktikum.eda') }}" class="btn btn-outline-light">Kembali ke Dashboard</a>
                        <a href="{{ route('praktikum.report.download') }}" class="btn btn-primary">Unduh Semua Data</a>
                    </div>
                </div>
            </section>

            @if(session('error'))
                <div class="alert alert-danger mt-4" role="alert" style="background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.3); color: #fee2e2;">
                    {{ session('error') }}
                </div>
            @endif

            <section class="chart-card mt-4">
                <div class="section-heading">
                    <div>
                        <h5>Filter Kategori</h5>
                        <p class="text-muted mb-0">Pilih kategori untuk menampilkan data dan metrik yang relevan.</p>
                    </div>
                    <form action="{{ route('praktikum.analysis') }}" method="get" class="d-flex flex-wrap gap-2 align-items-center">
                        <select name="kategori" class="form-select" style="min-width: 220px; background: rgba(255,255,255,0.05); color: #e5e7eb; border: 1px solid rgba(255,255,255,0.08);">
                            <option value="All" {{ $selectedCategory === 'All' ? 'selected' : '' }}>Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ $selectedCategory === $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary">Terapkan</button>
                        <a href="{{ route('praktikum.report.download', ['kategori' => $selectedCategory]) }}" class="btn btn-outline-light">Export Kategori</a>
                    </form>
                </div>
                <div class="card-grid">
                    <div class="feature-card">
                        <div class="label">Data Terfilter</div>
                        <div class="value">{{ $dataset->count() }}</div>
                        <div class="note">Baris data dalam kategori yang dipilih.</div>
                    </div>
                    <div class="feature-card">
                        <div class="label">Rata-rata Skor</div>
                        <div class="value">{{ $avgScore }}</div>
                        <div class="note">Rata-rata performa nilai.</div>
                    </div>
                    <div class="feature-card">
                        <div class="label">Rata-rata Nilai Tugas</div>
                        <div class="value">{{ $avgTaskScore }}</div>
                        <div class="note">Rata-rata skor tugas mahasiswa.</div>
                    </div>
                    <div class="feature-card">
                        <div class="label">Rata-rata Kehadiran</div>
                        <div class="value">{{ $avgAttendance }}%</div>
                        <div class="note">Persentase kehadiran kelas.</div>
                    </div>
                </div>
            </section>

            <section class="chart-card mt-4">
                <div class="section-heading">
                    <div>
                        <h5>Ringkasan Kategori</h5>
                        <p class="text-muted mb-0">Jumlah mahasiswa pada setiap kategori saat ini.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @foreach($categoryCounts as $category => $count)
                        <div class="feature-card">
                            <div class="label">{{ $category }}</div>
                            <div class="value">{{ $count }}</div>
                            <div class="note">Total mahasiswa kategori ini.</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="chart-card large mt-4">
                <header>
                    <div>
                        <h5>Grafik Kategori</h5>
                        <p class="text-muted mb-0">Distribusi jumlah mahasiswa per kategori.</p>
                    </div>
                </header>
                <div class="flex-grow-1" style="min-height: 420px;">
                    <canvas id="categoryBar"></canvas>
                </div>
            </section>

            <section class="chart-card large mt-4">
                <header>
                    <div>
                        <h5>Distribusi Segment</h5>
                        <p class="text-muted mb-0">Segmentasi kategori siswa berdasarkan performa skor.</p>
                    </div>
                    <div class="chart-actions">
                        <span class="legend-key"><span class="legend-bullet" style="background:#22c55e"></span> High Performer</span>
                        <span class="legend-key"><span class="legend-bullet" style="background:#38bdf8"></span> Average</span>
                        <span class="legend-key"><span class="legend-bullet" style="background:#fb7185"></span> At Risk</span>
                    </div>
                </header>
                <div class="flex-grow-1" style="min-height: 420px;">
                    <canvas id="filterBar"></canvas>
                </div>
            </section>

            <section class="table-card mt-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h5>Preview Data</h5>
                        <p class="text-muted mb-0">Ringkasan mahasiswa yang sesuai kategori saat ini.</p>
                    </div>
                    <span class="badge-pill blue">Kategori: {{ $selectedCategory }}</span>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Mahasiswa</th>
                                <th>Jam Belajar</th>
                                <th>Skor</th>
                                <th>Absensi</th>
                                <th>Nilai Tugas</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dataset as $item)
                                @php
                                    $badgeMap = [
                                        'Lancar' => 'success',
                                        'Average' => 'info',
                                        'Kurang Fokus' => 'warning',
                                        'Berperforma Tinggi' => 'success',
                                        'Risk' => 'danger',
                                    ];
                                    $badgeClass = $badgeMap[$item->kategori] ?? 'secondary';
                                @endphp
                                <tr>
                                    <td>{{ $item->id_mahasiswa }}</td>
                                    <td>{{ $item->jam_belajar_per_minggu }} jam</td>
                                    <td>{{ $item->skor_ujian }}</td>
                                    <td>{{ $item->kehadiran_persen }}%</td>
                                    <td>{{ $item->nilai_tugas }}</td>
                                    <td><span class="badge-category {{ $badgeClass }}">{{ $item->kategori }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-muted">Tidak ada data pada kategori ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        const performanceSegments = @json($performanceSegments);
        const filterCtx = document.getElementById('filterBar').getContext('2d');
        new Chart(filterCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(performanceSegments),
                datasets: [{
                    label: 'Mahasiswa',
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

        const categoryCounts = @json($categoryCounts);
        const categoryCtx = document.getElementById('categoryBar').getContext('2d');
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(categoryCounts),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: Object.values(categoryCounts),
                    backgroundColor: '#7c3aed',
                    borderColor: '#8b5cf6',
                    borderWidth: 1,
                    borderRadius: 12,
                    maxBarThickness: 60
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
    </script>
</body>
</html>