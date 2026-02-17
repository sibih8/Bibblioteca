<?php
    session_start();
    if (!isset($_SESSION["logged"]) || $_SESSION["logged"] !== true) {
        header("Location: login.php");
        exit();
    }

    include_once("db_common.php");

    $conn = new mysqli($servername, $username, $password, $database);
    if($conn -> connect_error){
        die("Connessione fallita: " . $conn -> connect_error);
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id_libro_raw = $_POST["id_libro"] ?? '';
        $id_utente = $_SESSION["id"];
        $oggi = date("Y-m-d");

        if (!ctype_digit((string)$id_libro_raw)) {
            header("Location: libri.php");
            exit();
        }

        $id_libro = (int)$id_libro_raw;

        $stmt = $conn->prepare("SELECT copie_disponibili FROM libri WHERE id = ?");
        $stmt->bind_param("i", $id_libro);
        $stmt->execute();
        $res = $stmt->get_result();
        $libro = $res->fetch_assoc();
        $stmt->close();

        if ($libro && $libro["copie_disponibili"] > 0) {
            $stmt_ins = $conn -> prepare("INSERT INTO prestiti (id_utente, id_libro, data_inizio) VALUES (?, ?, ?)");
            $stmt_ins -> bind_param("iis", $id_utente, $id_libro, $oggi);
            $stmt_ins -> execute();
            $stmt_ins -> close();

            $stmt_upd = $conn->prepare("UPDATE libri SET copie_disponibili = copie_disponibili - 1 WHERE id = ?");
            $stmt_upd->bind_param("i", $id_libro);
            $stmt_upd->execute();
            $stmt_upd->close();

            header("Location: prestiti.php");
            exit();
        } else {
            header("Location: libri.php");
            exit();
        }
    }

    $conn -> close();
    exit();
?>
