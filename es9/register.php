<?php
session_start();
include 'users.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username == "" || $password == "") {
        $message = "Compila tutti i campi.";
    }
    
    elseif (isset($users[$username])) {
        $message = "Questo username è già registrato.";
    }
    
    else {
        if (!isset($_SESSION["users_extra"])) {
            $_SESSION["users_extra"] = [];
        }

        $_SESSION["users_extra"][$username] = $password;

        $message = "Registrazione completata! Ora puoi fare il <a href='login.php'>login</a>.";
        
        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Registrazione</title>
</head>
<body>
    <h2>Registrazione nuovo utente</h2>

    <?php
        if($message){
            echo $message;
        }
    ?>

    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Registrati">
    </form>

    <p><a href="login.php">Torna al login</a></p>
</body>
</html>
