<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .success { color: green; }
        .btn { padding: 5px 10px; background-color: blue; color: white; text-decoration: none; }
        .btn-danger { background-color: red; }
        .btn-warning { background-color: orange; }
    </style>
</head>
<body>
    <h2>Dashboard Admin</h2>
    <p>Halo, <strong><?= $this->session->userdata('nama') ?></strong></p>
    <a href="<?= base_url('auth/logout') ?>">Logout</a>
    
    <hr>
    
    <?php if($this->session->flashdata('success')): ?>
        <p class="success"><?= $this->session->flashdata('success') ?></p>
    <?php endif; ?>
    
    <!-- ========== DAFTAR USER ========== -->
    <h3>Daftar User</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Member</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach($users as $u): ?>
            <tr>
                <td><?= $u->id_user ?></td>
                <td><?= $u->nama ?></td>
                <td><?= $u->email ?></td>
                <td><?= $u->role ?></td>
                <td><?= $u->is_member == 1 ? '✅ Member' : '❌ Bukan' ?></td>
                <td>
                    <a href="<?= base_url('admin/toggle_member/'.$u->id_user) ?>" class="btn btn-warning">
                        <?= $u->is_member == 1 ? 'Cabut Member' : 'Jadikan Member' ?>
                    </a>
                    <a href="<?= base_url('admin/delete_user/'.$u->id_user) ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <!-- ========== BOOKING WAITING ========== -->
    <h3>Booking Menunggu Assign Mekanik</h3>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Antrian</th><th>Perangkat</th><th>Keluhan</th><th>Assign ke</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach($bookings as $b): ?>
            <form method="post" action="<?= base_url('admin/assign') ?>">
                <input type="hidden" name="id_booking" value="<?= $b->id_booking ?>">
                <tr>
                    <td><?= $b->tanggal_booking ?></td>
                    <td><?= $b->no_antrian ?></td>
                    <td><?= $b->perangkat ?> (<?= $b->device_type ?>)</td>
                    <td><?= $b->keluhan ?></td>
                    <td>
                        <select name="id_mekanik" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach($mekanik as $m): ?>
                            <option value="<?= $m->id_user ?>"><?= $m->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><button type="submit" class="btn">Assign</button></td>
                </tr>
            </form>
            <?php endforeach; ?>
            <?php if(empty($bookings)): ?>
            <tr><td colspan="6" style="text-align: center;">Tidak ada booking menunggu</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>