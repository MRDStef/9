<?php
$users = [
    "admin" =>  "1234",
];

// Se nella sessione esistono utenti aggiunti da register.php, uniscili
if (isset($_SESSION["users_extra"])) {
    $users = array_merge($users, $_SESSION["users_extra"]);
}
?>
