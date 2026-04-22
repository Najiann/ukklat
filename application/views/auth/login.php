<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h1>LOGIN</h1>
    <form method="post" action="<?= base_url('auth/login') ?>">
        <?= $this->session->flashdata('error'); ?>
        <input id="email" name="email" type="text" placeholder="EMAILNYAWOI">
        <input id="password" name="password" type="password" placeholder="PASSWORDJANGANSALAHKOCAK">
        <button type="submit">SUBMITLOGIN</button>
        <button><a href="register">BELOM PUNYA AKUN SINI</a></button>
    </form>
</body>
</html>