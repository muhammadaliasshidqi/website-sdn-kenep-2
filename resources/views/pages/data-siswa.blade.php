@extends('layouts.app')

@section('title', 'Data Siswa - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
    <style>
        .siswa-section {
            max-width: 1100px;
            margin: 0 auto;
            padding: 3rem 1rem;
        }

        /* ---- Stats Bar ---- */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s;
            border-top: 4px solid #2563eb;
        }

        .stat-card:nth-child(2) {
            border-top-color: #16a34a;
        }

        .stat-card:nth-child(3) {
            border-top-color: #d97706;
        }

        .stat-card:nth-child(4) {
            border-top-color: #db2777;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        /* ---- Section Heading ---- */
        .section-heading {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid #2563eb;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ---- Rekap Per Kelas ---- */
        .kelas-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .kelas-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .kelas-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .kelas-card-header {
            padding: 1.25rem 1.5rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .kelas-card-header h3 {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .kelas-card-header span {
            font-size: 2rem;
        }

        .kelas-card:nth-child(1) .kelas-card-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }

        .kelas-card:nth-child(2) .kelas-card-header {
            background: linear-gradient(135deg, #16a34a, #15803d);
        }

        .kelas-card:nth-child(3) .kelas-card-header {
            background: linear-gradient(135deg, #d97706, #b45309);
        }

        .kelas-card:nth-child(4) .kelas-card-header {
            background: linear-gradient(135deg, #db2777, #be185d);
        }

        .kelas-card:nth-child(5) .kelas-card-header {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
        }

        .kelas-card:nth-child(6) .kelas-card-header {
            background: linear-gradient(135deg, #0891b2, #0e7490);
        }

        .kelas-card-body {
            padding: 1.25rem 1.5rem;
        }

        .kelas-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #f1f5f9;
            font-size: 0.9rem;
            color: #475569;
        }

        .kelas-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .kelas-row span:last-child {
            font-weight: 700;
            color: #1e293b;
        }

        .kelas-progress {
            margin-top: 0.75rem;
            height: 6px;
            background: #f1f5f9;
            border-radius: 3px;
            overflow: hidden;
        }

        .kelas-progress-bar {
            height: 100%;
            border-radius: 3px;
            background: #2563eb;
        }

        /* ---- Chart Wrapper ---- */
        .chart-wrapper {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
            padding: 2rem;
            margin-bottom: 3rem;
        }

        .bar-chart {
            display: flex;
            align-items: flex-end;
            gap: 1rem;
            height: 200px;
            margin-top: 1.5rem;
        }

        .bar-group {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .bar-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 600;
        }

        .bars {
            display: flex;
            gap: 4px;
            align-items: flex-end;
        }

        .bar-l,
        .bar-p {
            width: 28px;
            border-radius: 4px 4px 0 0;
            position: relative;
        }

        .bar-l {
            background: #2563eb;
        }

        .bar-p {
            background: #db2777;
        }

        .bar-count {
            position: absolute;
            top: -1.25rem;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.7rem;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
        }

        .chart-legend {
            display: flex;
            gap: 1.5rem;
            margin-top: 1rem;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: #64748b;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        /* ---- Tabel ---- */
        .table-wrapper {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .table-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 1.25rem 1.5rem;
        }

        .table-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .table-wrapper table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-wrapper th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }

        .table-wrapper td {
            padding: 0.9rem 1rem;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .table-wrapper tr:last-child td {
            border-bottom: none;
            font-weight: 700;
            color: #1e293b;
            background: #f8fafc;
        }

        .table-wrapper tr:hover td {
            background: #f8fafc;
        }

        @media (max-width: 768px) {
            .stats-bar {
                grid-template-columns: repeat(2, 1fr);
            }

            .kelas-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .bar-l,
            .bar-p {
                width: 18px;
            }
        }

        @media (max-width: 480px) {
            .kelas-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')

    <div class="page-header">
        <h1>🧑‍🎒 Data Peserta Didik</h1>
        <p>Rekapitulasi Data Siswa SDN Kenep 2 Balen — Tahun Ajaran 2025/2026</p>
    </div>

    <div class="siswa-section">

        {{-- Stats Bar --}}
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-icon">🧑‍🎒</div>
                <div class="stat-number">178</div>
                <div class="stat-label">Total Peserta Didik</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👦</div>
                <div class="stat-number">92</div>
                <div class="stat-label">Siswa Laki-laki</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👧</div>
                <div class="stat-number">86</div>
                <div class="stat-label">Siswa Perempuan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-number">6</div>
                <div class="stat-label">Total Rombel (Kelas)</div>
            </div>
        </div>

        {{-- Rekap Per Kelas --}}
        <h3 class="section-heading">📊 Rekap Siswa Per Kelas</h3>
        <div class="kelas-grid">

            <div class="kelas-card">
                <div class="kelas-card-header">
                    <h3>Kelas I</h3>
                    <span>🏫</span>
                </div>
                <div class="kelas-card-body">
                    <div class="kelas-row"><span>Laki-laki</span><span>16</span></div>
                    <div class="kelas-row"><span>Perempuan</span><span>14</span></div>
                    <div class="kelas-row"><span>Total</span><span>30</span></div>
                    <div class="kelas-progress">
                        <div class="kelas-progress-bar" style="width:68%; background:#2563eb;"></div>
                    </div>
                </div>
            </div>

            <div class="kelas-card">
                <div class="kelas-card-header">
                    <h3>Kelas II</h3>
                    <span>🏫</span>
                </div>
                <div class="kelas-card-body">
                    <div class="kelas-row"><span>Laki-laki</span><span>15</span></div>
                    <div class="kelas-row"><span>Perempuan</span><span>14</span></div>
                    <div class="kelas-row"><span>Total</span><span>29</span></div>
                    <div class="kelas-progress">
                        <div class="kelas-progress-bar" style="width:66%; background:#16a34a;"></div>
                    </div>
                </div>
            </div>

            <div class="kelas-card">
                <div class="kelas-card-header">
                    <h3>Kelas III</h3>
                    <span>🏫</span>
                </div>
                <div class="kelas-card-body">
                    <div class="kelas-row"><span>Laki-laki</span><span>16</span></div>
                    <div class="kelas-row"><span>Perempuan</span><span>14</span></div>
                    <div class="kelas-row"><span>Total</span><span>30</span></div>
                    <div class="kelas-progress">
                        <div class="kelas-progress-bar" style="width:68%; background:#d97706;"></div>
                    </div>
                </div>
            </div>

            <div class="kelas-card">
                <div class="kelas-card-header">
                    <h3>Kelas IV</h3>
                    <span>🏫</span>
                </div>
                <div class="kelas-card-body">
                    <div class="kelas-row"><span>Laki-laki</span><span>15</span></div>
                    <div class="kelas-row"><span>Perempuan</span><span>15</span></div>
                    <div class="kelas-row"><span>Total</span><span>30</span></div>
                    <div class="kelas-progress">
                        <div class="kelas-progress-bar" style="width:68%; background:#db2777;"></div>
                    </div>
                </div>
            </div>

            <div class="kelas-card">
                <div class="kelas-card-header">
                    <h3>Kelas V</h3>
                    <span>🏫</span>
                </div>
                <div class="kelas-card-body">
                    <div class="kelas-row"><span>Laki-laki</span><span>14</span></div>
                    <div class="kelas-row"><span>Perempuan</span><span>15</span></div>
                    <div class="kelas-row"><span>Total</span><span>29</span></div>
                    <div class="kelas-progress">
                        <div class="kelas-progress-bar" style="width:66%; background:#7c3aed;"></div>
                    </div>
                </div>
            </div>

            <div class="kelas-card">
                <div class="kelas-card-header">
                    <h3>Kelas VI</h3>
                    <span>🏫</span>
                </div>
                <div class="kelas-card-body">
                    <div class="kelas-row"><span>Laki-laki</span><span>16</span></div>
                    <div class="kelas-row"><span>Perempuan</span><span>14</span></div>
                    <div class="kelas-row"><span>Total</span><span>30</span></div>
                    <div class="kelas-progress">
                        <div class="kelas-progress-bar" style="width:68%; background:#0891b2;"></div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Bar Chart Visual --}}
        <h3 class="section-heading">📈 Grafik Jumlah Siswa per Kelas</h3>
        <div class="chart-wrapper">
            <div class="bar-chart">
                @php
                    $kelas = [
                        ['label' => 'Kelas I', 'l' => 16, 'p' => 14, 'max' => 30],
                        ['label' => 'Kelas II', 'l' => 15, 'p' => 14, 'max' => 30],
                        ['label' => 'Kelas III', 'l' => 16, 'p' => 14, 'max' => 30],
                        ['label' => 'Kelas IV', 'l' => 15, 'p' => 15, 'max' => 30],
                        ['label' => 'Kelas V', 'l' => 14, 'p' => 15, 'max' => 30],
                        ['label' => 'Kelas VI', 'l' => 16, 'p' => 14, 'max' => 30],
                    ];
                    $maxH = 180;
                @endphp
                @foreach($kelas as $k)
                    <div class="bar-group">
                        <div class="bars">
                            <div class="bar-l" style="height:{{ ($k['l'] / $k['max']) * $maxH }}px;">
                                <span class="bar-count">{{ $k['l'] }}</span>
                            </div>
                            <div class="bar-p" style="height:{{ ($k['p'] / $k['max']) * $maxH }}px;">
                                <span class="bar-count">{{ $k['p'] }}</span>
                            </div>
                        </div>
                        <span class="bar-label">{{ $k['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="chart-legend">
                <div class="legend-item">
                    <div class="legend-dot" style="background:#2563eb;"></div> Laki-laki
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#db2777;"></div> Perempuan
                </div>
            </div>
        </div>

        {{-- Tabel Rekapitulasi --}}
        <h3 class="section-heading">📋 Tabel Rekapitulasi Siswa</h3>
        <div class="table-wrapper">
            <div class="table-header">
                <h3>📜 Rekap Data Siswa SDN Kenep 2 Balen — TA 2025/2026</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Laki-laki</th>
                        <th>Perempuan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Kelas I</td>
                        <td>—</td>
                        <td>16</td>
                        <td>14</td>
                        <td><strong>30</strong></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Kelas II</td>
                        <td>—</td>
                        <td>15</td>
                        <td>14</td>
                        <td><strong>29</strong></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Kelas III</td>
                        <td>—</td>
                        <td>16</td>
                        <td>14</td>
                        <td><strong>30</strong></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Kelas IV</td>
                        <td>—</td>
                        <td>15</td>
                        <td>15</td>
                        <td><strong>30</strong></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Kelas V</td>
                        <td>—</td>
                        <td>14</td>
                        <td>15</td>
                        <td><strong>29</strong></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Kelas VI</td>
                        <td>—</td>
                        <td>16</td>
                        <td>14</td>
                        <td><strong>30</strong></td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>Total Keseluruhan</strong></td>
                        <td><strong>92</strong></td>
                        <td><strong>86</strong></td>
                        <td><strong>178</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div
            style="background:#fef9c3; border:1px solid #fde047; border-radius:0.75rem; padding:1rem 1.5rem; color:#92400e;">
            <strong>📝 Catatan:</strong> Data jumlah siswa dan nama wali kelas bersifat estimasi dan dapat diperbarui oleh
            administrator sekolah sesuai data Dapodik terbaru.
        </div>

    </div>

@endsection