<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi Pengajuan Izin</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .status-created { background-color: #e3f2fd; color: #1976d2; }
        .status-approved { background-color: #e8f5e8; color: #2e7d32; }
        .status-rejected { background-color: #ffebee; color: #c62828; }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .info-table th,
        .info-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .info-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
            width: 140px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin: 10px 0;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .alert-info { background-color: #d1ecf1; border-left: 4px solid #17a2b8; }
        .alert-success { background-color: #d4edda; border-left: 4px solid #28a745; }
        .alert-danger { background-color: #f8d7da; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                @if($type === 'created')
                    📋 Pengajuan Izin Baru
                @elseif($type === 'approved')
                    ✅ Pengajuan Izin Disetujui
                @elseif($type === 'rejected')
                    ❌ Pengajuan Izin Ditolak
                @endif
            </h1>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Status Badge -->
            <div class="status-badge status-{{ $type }}">
                @if($type === 'created')
                    Menunggu Persetujuan
                @elseif($type === 'approved')
                    Disetujui {{ $level ? "Level $level" : '' }}
                @elseif($type === 'rejected')
                    Ditolak {{ $level ? "Level $level" : '' }}
                @endif
            </div>

            <!-- Greeting -->
            <p>
                @if($type === 'created')
                    Halo, ada pengajuan izin baru yang memerlukan persetujuan Anda.
                @elseif($type === 'approved')
                    Halo {{ $izin->pegawai->nama }}, pengajuan izin Anda telah disetujui.
                @elseif($type === 'rejected')
                    Halo {{ $izin->pegawai->nama }}, pengajuan izin Anda telah ditolak.
                @endif
            </p>

            <!-- Detail Information -->
            <table class="info-table">
                <tr>
                    <th>NIP</th>
                    <td>{{ $izin->nip }}</td>
                </tr>
                <tr>
                    <th>Nama Pegawai</th>
                    <td>{{ $izin->pegawai->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Izin</th>
                    <td>{{ ucwords(str_replace('_', ' ', $izin->jenis_izin)) }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pengajuan</th>
                    <td>{{ $izin->tgl_pengajuan->format('d F Y') }}</td>
                </tr>
                <tr>
                    <th>Tanggal Izin</th>
                    <td>
                        {{ $izin->tgl_awal->format('d F Y') }}
                        @if($izin->tgl_awal->format('Y-m-d') !== $izin->tgl_akhir->format('Y-m-d'))
                            s.d {{ $izin->tgl_akhir->format('d F Y') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Jumlah Hari</th>
                    <td>{{ $izin->hari }} hari</td>
                </tr>
                <tr>
                    <th>Alasan</th>
                    <td>{{ $izin->alasan_izin }}</td>
                </tr>
                @if($izin->eviden)
                <tr>
                    <th>Bukti</th>
                    <td>✅ File bukti tersedia</td>
                </tr>
                @endif
            </table>

            <!-- Approval Status -->
            @if($type === 'created')
                <div class="alert alert-info">
                    <strong>Status Persetujuan:</strong><br>
                    Level 1 ({{ $izin->approver1->nama ?? $izin->approval1 }}): Menunggu<br>
                    Level 2 ({{ $izin->approver2->nama ?? $izin->approval2 }}): Menunggu
                </div>
            @elseif($type === 'approved' || $type === 'rejected')
                @if($izin->approve1 !== '0' || $izin->approve2 !== '0')
                <div class="alert alert-{{ $type === 'approved' ? 'success' : 'danger' }}">
                    <strong>Riwayat Persetujuan:</strong><br>
                    @if($izin->approve1 !== '0')
                        Level 1 ({{ $izin->approver1->nama ?? $izin->approval1 }}): 
                        {{ $izin->approve1 === '2' ? 'Disetujui' : 'Ditolak' }}
                        pada {{ $izin->tgl_approve1->format('d F Y') }}<br>
                        @if($izin->approve1 === '1' && $izin->alasan_reject1)
                            <em>Alasan: {{ $izin->alasan_reject1 }}</em><br>
                        @endif
                    @endif
                    @if($izin->approve2 !== '0')
                        Level 2 ({{ $izin->approver2->nama ?? $izin->approval2 }}): 
                        {{ $izin->approve2 === '2' ? 'Disetujui' : 'Ditolak' }}
                        pada {{ $izin->tgl_approve2->format('d F Y') }}<br>
                        @if($izin->approve2 === '1' && $izin->alasan_reject2)
                            <em>Alasan: {{ $izin->alasan_reject2 }}</em><br>
                        @endif
                    @endif
                </div>
                @endif
            @endif

            <!-- Action Button -->
            @if($type === 'created')
                <div style="text-align: center; margin: 30px 0;">
                    <a href="{{ url('/izin/' . $izin->id) }}" class="button">
                        Lihat Detail Pengajuan
                    </a>
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                Email ini dikirim secara otomatis dari Sistem HRIS.<br>
                Untuk informasi lebih lanjut, silakan hubungi bagian SDM.
            </p>
            <p style="margin-top: 10px;">
                <small>© {{ date('Y') }} PT. [Nama Perusahaan]. All rights reserved.</small>
            </p>
        </div>
    </div>
</body>
</html>
