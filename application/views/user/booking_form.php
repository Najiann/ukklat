<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form booking</title>
</head>
<body>
    <h1>FORM BOOKING</h1>
    <a href="<?= site_url('user/dashboard'); ?>">kembali ke dashboard</a>

    <?php if($this->session->flashdata('error')): ?>
        <p><?= $this->session->flashdata('error') ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('user/do_booking') ?>">
        <label>Nama Perangkat</label>
        <input type="text" name="perangkat" placeholder="asus rog" required>

        <label>Tipe Device:</label>
        <select name="device_type" required>
            <option value="">--pilih--</option>
            <option value="Laptop">Laptop</option>
            <option value="PC">PC/Desktop</option>
            <option value="Macbook">Macbook</option>
        </select>

        <label>Keluhan / Masalah</label>
        <textarea name="keluhan" rows="4" placeholder="Jelaskan Keluhan Anda" required></textarea>

        <label>Tanggal Booking</label>
        <input type="date" name="tanggal_booking" min=<?= date('Y-m-d') ?> required>
        <small>pilih tanggalnya woi</small>

        <button type="submit">BOOKING NOW GUYS</button>
    </form>
</body>
</html>