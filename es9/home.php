<?php
session_start();

if (!isset($_SESSION["utente"])) {
    header("Location: login.php");
    exit;
}

$piatti = [
    "Pizza Margherita",
    "Pizza Prosciutto",
    "Pizza Funghi",
    "Pizza Quattro Stagioni",
    "Pizza Salame Piccante",
    "Pizza Wurstel e Patatine",
];

$tavoli = [
    "Tavolo 1",
    "Tavolo 2",
    "Tavolo 3",
    "Tavolo 4",
    "Tavolo 5",
    "Tavolo 6",
    "Tavolo 7",
];

if (isset($_SESSION["ordini"])) {
    $ordini = $_SESSION["ordini"];
} else {
    $ordini = array();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_SESSION["tavolo"]) && isset($_SESSION["piatto"]) && isset($_SESSION["quantita"])) {
        $tavolo = $_POST["tavolo"];
        $piatti = $_POST["piatto"];
        $quantita = $_POST["quantita"];
        $ordini[] = array($tavolo, array($piatti, $quantita));

        $_SESSION["ordini"] = $ordini;
    
    }

    header("Location: home.php");
    exit;
}

$utente = $_SESSION["utente"];

if (isset($_POST['delete_account']) && $_POST['delete_account'] == 'yes') {
    if (isset($_SESSION["users_extra"][$utente])) {
        unset($_SESSION["users_extra"][$utente]);
    }
    
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
    <h2>Benvenuto, <?php echo htmlspecialchars($utente); ?>!</h2>

    <form action="" method="POST">
        <label for="tavolo">Inserisci il tavolo:</label><br>
        <?php foreach ($tavoli as $tavolo){
            echo "<input type=\"radio\" value=\"{$tavolo}\" name=\"tavolo\">{$tavolo}</option> <br>";
        } ?>
        
        <br>
        
        <label for="piatto">Scegli un piatto</label><br>
        <?php foreach ($piatti as $piatto){
            echo "<input type=\"checkbox\" value=\"{$piatto}\" name=\"piatto[]\">{$piatto}</input><input type=\"number\" min=\"1\" max=\"10\" name=\"quantita\" value=\"1\"> <br>";
        } ?>

        <br>
        
        <button type="submit">Ordina</button>
    </form>

    <br>
    <br>
    <br>
    
    <h3>Ordini effettuati:</h3>
    <?php
    
        var_dump($ordini);

        foreach ($ordini as $ordine) {
            echo "<p>" . $ordine[0] . ":<br>";
            foreach ($ordine[1] as $piatto) {
                echo $piatto[0] . " x " . $piatto[1] . "<br>";
            }
            echo "</p>";
        }
    
    ?>
    <button><a href="destroy.php">Elimina sessione</a></button>


    <br>
    <br>
    <br>



    <form method="post" action="">
        <input type="hidden" name="delete_account" value="yes">
        <input type="submit" value="Elimina il mio account" style="color: red; background-color: lightgray;">
    </form>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
