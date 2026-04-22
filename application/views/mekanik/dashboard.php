<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mekanik Dashboard</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .success { color: green; }
        .btn { padding: 5px 10px; background-color: blue; color: white; text-decoration: none; }
        .btn-success { background-color: green; }
    </style>
</head>
<body>
    <h2>Dashboard Mekanik</h2>
    <p>Halo, <strong><?= $this->session->userdata('nama') ?></strong></p>
    <a href="<?= base_url('auth/logout') ?>">Logout</a>
    
    <hr>
    
    <?php if($this->session->flashdata('success')): ?>
        <p class="success"><?= $this->session->flashdata('success') ?></p>
    <?php endif; ?>
    
    <h3>Tugas Saya</h3>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Antrian</th><th>Perangkat</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach($tugas as $t): ?>
            <tr>
                <td><?= $t->tanggal_booking ?></td>
                <td><?= $t->no_antrian ?></td>
                <td><?= $t->perangkat ?> (<?= $t->device_type ?>)</td>
                <td><?= $t->keluhan ?></td>
                <td>
                    <?php if($t->status == 'waiting'): ?>
                        <span style="color: orange;">⏳ Menunggu</span>
                    <?php elseif($t->status == 'progress'): ?>
                        <span style="color: blue;">🔧 Sedang Dikerjakan</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($t->status == 'waiting'): ?>
                        <a href="<?= base_url('mekanik/start/'.$t->id_booking) ?>" class="btn">Mulai Kerjakan</a>
                    <?php elseif($t->status == 'progress'): ?>
                        <a href="<?= base_url('mekanik/finish_form/'.$t->id_booking) ?>" class="btn btn-success">Selesai & Input Sparepart</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($tugas)): ?>
            <tr><td colspan="6" style="text-align: center;">Tidak ada tugas</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>