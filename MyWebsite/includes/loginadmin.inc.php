<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Login Admin Dashboard</h1>
    <form method="POST" action="../action/adminlogin.action.php">
        <label for="password">Introduceți parola:</label>
        <input type="password" name="password" id="password" required>
        <button type="submit">Autentificare</button>
    </form>
</body>
</html>
