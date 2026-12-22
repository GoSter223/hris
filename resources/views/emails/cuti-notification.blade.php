<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi Pengajuan Cuti</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            background-color: #28a745;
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
                    🏖️ Pengajuan Cuti Baru
                @elseif($type === 'approved')
                    ✅ Pengajuan Cuti Disetujui
                @elseif($type === 'rejected')
                    ❌ Pengajuan Cuti Ditolak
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
                    Halo, ada pengajuan cuti baru yang memerlukan persetujuan Anda.
                @elseif($type === 'approved')
                    Halo {{ $cuti->pegawai->nama }}, pengajuan cuti Anda telah disetujui.
                @elseif($type === 'rejected')
                    Halo {{ $cuti->pegawai->nama }}, pengajuan cuti Anda telah ditolak.
                @endif
            </p>

            <!-- Detail Information -->
            <table class="info-table">
                <tr>
                    <th>NIP</th>
                    <td>{{ $cuti->nip }}</td>
                </tr>
                <tr>
                    <th>Nama Pegawai</th>
                    <td>{{ $cuti->pegawai->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Cuti</th>
                    <td>{{ $cuti->jenisCuti->nama_cuti ?? $cuti->jenis_cuti }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pengajuan</th>
                    <td>{{ $cuti->tgl_pengajuan->format('d F Y') }}</td>
                </tr>
                <tr>
                    <th>Tanggal Cuti</th>
                    <td>
                        {{ $cuti->tgl_awal->format('d F Y') }}
                        @if($cuti->tgl_awal->format('Y-m-d') !== $cuti->tgl_akhir->format('Y-m-d'))
                            s.d {{ $cuti->tgl_akhir->format('d F Y') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Jumlah Hari</th>
                    <td>{{ $cuti->hari }} hari</td>
                </tr>
                <tr>
                    <th>Keperluan</th>
                    <td>{{ $cuti->keperluan_cuti }}</td>
                </tr>
                @if($cuti->alamat)
                <tr>
                    <th>Alamat Cuti</th>
                    <td>{{ $cuti->alamat }}</td>
                </tr>
                @endif
                @if($cuti->telepon)
                <tr>
                    <th>No. Telepon</th>
                    <td>{{ $cuti->telepon }}</td>
                </tr>
                @endif
            </table>

            <!-- Approval Status -->
            @if($type === 'created')
                <div class="alert alert-info">
                    <strong>Status Persetujuan:</strong><br>
                    Level 1 ({{ $cuti->approver1->nama ?? $cuti->approval1 }}): Menunggu<br>
                    Level 2 ({{ $cuti->approver2->nama ?? $cuti->approval2 }}): Menunggu
                </div>
            @elseif($type === 'approved' || $type === 'rejected')
                @if($cuti->approve1 !== '0' || $cuti->approve2 !== '0')
                <div class="alert alert-{{ $type === 'approved' ? 'success' : 'danger' }}">
                    <strong>Riwayat Persetujuan:</strong><br>
                    @if($cuti->approve1 !== '0')
                        Level 1 ({{ $cuti->approver1->nama ?? $cuti->approval1 }}): 
                        {{ $cuti->approve1 === '2' ? 'Disetujui' : 'Ditolak' }}
                        pada {{ $cuti->tgl_approve1->format('d F Y') }}<br>
                        @if($cuti->approve1 === '1' && $cuti->alasan_reject1)
                            <em>Alasan: {{ $cuti->alasan_reject1 }}</em><br>
                        @endif
                    @endif
                    @if($cuti->approve2 !== '0')
                        Level 2 ({{ $cuti->approver2->nama ?? $cuti->approval2 }}): 
                        {{ $cuti->approve2 === '2' ? 'Disetujui' : 'Ditolak' }}
                        pada {{ $cuti->tgl_approve2->format('d F Y') }}<br>
                        @if($cuti->approve2 === '1' && $cuti->alasan_reject2)
                            <em>Alasan: {{ $cuti->alasan_reject2 }}</em><br>
                        @endif
                    @endif
                </div>
                @endif
            @endif

            <!-- Action Button -->
            @if($type === 'created')
                <div style="text-align: center; margin: 30px 0;">
                    <a href="{{ url('/cuti/' . $cuti->id) }}" class="button">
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
