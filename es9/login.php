<?php
session_start();
include 'users.php';

if (isset($_SESSION["utente"])) {
    header("Location: home.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if (isset($users[$username]) && $users[$username] == $password) {
        $_SESSION["utente"] = $username;
        header("Location: home.php");
        exit;
    } else {
        $error = "Credenziali non valide!";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>

    <p>Non hai un account? <a href="register.php">Registrati qui</a></p>

    <h3>Elenco degli utenti registrati:</h3>
    <ul>
        <?php
        // Stampa gli utenti esistenti (quelli nel file di users.php)
        foreach ($users as $username => $data) {
            echo "<li>Username: " . htmlspecialchars($username) . "</li>";
        }
        
        ?>
    </ul>

</body>
</html>
