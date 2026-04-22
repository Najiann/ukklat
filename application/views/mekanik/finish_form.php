<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Selesai Servis</title>
    <style>
        .container { width: 500px; margin: 0 auto; }
        input, select, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { padding: 10px 20px; background-color: green; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Selesai Servis</h2>
        <a href="<?= base_url('mekanik') ?>">← Kembali</a>
        
        <hr>
        
        <p><strong>Perangkat:</strong> <?= $booking->perangkat ?> (<?= $booking->device_type ?>)</p>
        <p><strong>Keluhan:</strong> <?= $booking->keluhan ?></p>
        
        <hr>
        
        <form method="post" action="<?= base_url('mekanik/finish') ?>">
            <input type="hidden" name="id_booking" value="<?= $booking->id_booking ?>">
            
            <div>
                <label>Total Biaya Jasa (Rp):</label>
                <input type="number" name="total_jasa" placeholder="Contoh: 150000" required>
            </div>
            
            <div>
                <label>Sparepart yang Dipakai:</label>
                <select name="id_sparepart" required>
                    <option value="">-- Pilih Sparepart --</option>
                    <?php foreach($sparepart as $s): ?>
                    <option value="<?= $s->id_sparepart ?>"><?= $s->nama_sparepart ?> - Rp <?= number_format($s->harga,0,',','.') ?> (Stok: <?= $s->stok ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label>Jumlah:</label>
                <input type="number" name="jumlah" value="1" required>
            </div>
            
            <button type="submit">SELESAIKAN SERVIS</button>
        </form>
    </div>
</body>
</html>