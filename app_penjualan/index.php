<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>app-penjualan login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <form action="cek_login.php" method="POST">
        <h2 class="h2">Form Login</h2>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <br><br>
        <label for="password">Paswoord</label>
        <input type="password" name="password" id="password" required>
        <br>

        <button type="submit">Login</button>
    </form>
</body>
</html>