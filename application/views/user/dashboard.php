<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user - dashboard</title>
</head>
<body>
    <h1>dashboard pelanggan</h1>
    <p>Halo! Selamat Datang <strong><?= $this->session->userdata('nama'); ?></strong></p>

    <!-- status member -->
     <?php if($user->is_member == 1): ?>
        <p class="member">Member mendapatkan diskon</p>
    <?php else: ?>
        <p class="bukan_member  ">bukan member</p>
    <?php endif; ?>

    <hr>
    <a href="<?= site_url('user/booking') ?>" class="btn">+ Booking Baru</a>
    <a href="<?= site_url('auth/logout') ?>">logout</a>

    <hr>
    <?php if($this->session->flashdata('success')): ?>
        <p><?= $this->session->flashdata('success') ?></p>
    <?php endif; ?>

    <h2>RIWAYAT BOOKING</h2>
    <table border="1" cellpadding="8">
        <tr>
            <td>No</td>
            <td>Tanggal</td>
            <td>No Antrian</td>
            <td>Perangkat</td>
            <td>Keluhan</td>
            <td>Mekanik</td>
            <td>Status</td>
        </tr>
        <?php
            if (!empty($booking)) {
                $no = 1;
                foreach ($booking as $b) : 
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $b->tanggal_booking; ?></td>
            <td><?= $b->no_antrian; ?></td>
            <td><?= $b->perangkat; ?></td>
            <td><?= $b->keluhan; ?></td>
            <td>
                <?php if($b->id_mekanik == NULL): ?>
                    <span style="color: orange;">Belum Ditugaskan</span>
                <?php else: ?>
                    <?= $b->nama_mekanik ?>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($b->status == 'waiting') : ?>
                    <span style="color: orange;">Menunggu</span>
                <?php elseif ($b->status == 'progress') : ?>
                    <span style="color: blue;">Sedang di kerjakan</span>
                <?php else: ?>
                    <span style="color: green;">Selesai</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php
            endforeach;
            }
        ?>
    </table>
</body>
</html>