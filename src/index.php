<?php
    session_start();
    if (!isset($_SESSION["logged"]) || $_SESSION["logged"] !== true) {
        header("Location: login.php");
        exit();
    }

    if (isset($_SESSION["ruolo"]) && $_SESSION["ruolo"] === "bibliotecario") {
        header("Location: gestione_restituzioni.php");
        exit();
    }

    header("Location: libri.php");
    exit();
?>
