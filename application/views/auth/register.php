<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
</head>
<body>
    <h1>REGISTER</h1>
    <form method="post" action="<?= site_url('auth/register'); ?>">
        <input id="nama" name="nama" type="text" placeholder="NAMANYADLU">
        <input id="email" name="email" type="email" placeholder="EMAILNYAWOI">
        <input id="password" name="password" type="password" placeholder="PASSWORDJANGANSALAHKOCAK">
        <button type="submit">REGISTER</button>
    </form>
</body>
</html>