<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Reservasi Ruangan - SIRA</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            background-color: #fff;
            padding: 20px;
            font-size: 14px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 5px 0 0 0;
            font-size: 14px;
            font-weight: normal;
            color: #666;
        }

        .info-filter {
            margin-bottom: 20px;
            font-size: 13px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }

        .table td {
            font-size: 13px;
        }

        .footer-sig {
            margin-top: 50px;
            text-align: right;
        }

        .sig-box {
            display: inline-block;
            text-align: center;
            width: 200px;
        }

        .sig-space {
            height: 70px;
        }

        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>SISTEM RESERVASI RUANGAN (SIRA)</h1>
        <h2>LAPORAN PENGGUNAAN RUANGAN UNIVERSITAS</h2>
    </div>

    <div class="info-filter">
        <p><strong>Tanggal Cetak:</strong> <?= date('d M Y, H:i') ?></p>
        <?php if (!empty($filters['start_date']) || !empty($filters['end_date'])): ?>
            <p><strong>Periode Laporan:</strong> 
                <?= !empty($filters['start_date']) ? date('d M Y', strtotime($filters['start_date'])) : '-' ?> 
                s/d 
                <?= !empty($filters['end_date']) ? date('d M Y', strtotime($filters['end_date'])) : '-' ?>
            </p>
        <?php else: ?>
            <p><strong>Periode Laporan:</strong> Semua Waktu</p>
        <?php endif; ?>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Pemohon</th>
                <th>Ruangan</th>
                <th>Gedung</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Keperluan / Acara</th>
                <th style="width: 60px;">Peserta</th>
                <th style="width: 80px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reservations)): ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 30px 0;">Tidak ada data reservasi.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($reservations as $res): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= esc($res['user_name']) ?></strong><br>
                            <span style="font-size: 11px; color: #666;"><?= esc($res['user_id_number']) ?></span>
                        </td>
                        <td><strong><?= esc($res['room_name']) ?></strong></td>
                        <td><?= esc($res['building_name']) ?></td>
                        <td><?= date('d M Y', strtotime($res['date'])) ?></td>
                        <td><?= substr($res['time_start'], 0, 5) ?> - <?= substr($res['time_end'], 0, 5) ?></td>
                        <td><?= esc($res['purpose']) ?></td>
                        <td><?= esc($res['participants']) ?> Orang</td>
                        <td><?= strtoupper($res['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer-sig">
        <div class="sig-box">
            <p>Mengetahui,</p>
            <p>Petugas SIRA</p>
            <div class="sig-space"></div>
            <p>_______________________</p>
        </div>
    </div>

</body>
</html>
