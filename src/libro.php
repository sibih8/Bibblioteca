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

    if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
        header("Location: libri.php");
        exit();
    }

    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM libri WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $libro = $result->fetch_assoc();
    $stmt->close();

    if (!$libro) {
        header("Location: libri.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title><?php echo $libro["titolo"]; ?> - BiblioTech</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        h1 {
            color: #333;
        }
        p {
            color: #555;
            line-height: 1.6;
        }
        form {
            margin-top: 20px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .nav {
            margin-top: 20px;
            padding: 10px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <h1><?php echo $libro["titolo"]; ?></h1>
    <p><strong>Autore:</strong> <?php echo $libro["autore"]; ?></p>
    <p><strong>ISBN:</strong> <?php echo $libro["isbn"]; ?></p>
    <p><strong>Copie totali:</strong> <?php echo $libro["copie_totali"]; ?></p>
    <p><strong>Copie disponibili:</strong> <?php echo $libro["copie_disponibili"]; ?></p>

    <?php if ($_SESSION["ruolo"] == "studente") { ?>
        <?php if ($libro["copie_disponibili"] > 0) { ?>
            <form method="post" action="prestito_azione.php">
            <input type="hidden" name="id_libro" value="<?php echo $libro["id"]; ?>">
            <input type="submit" value="Prendi in prestito">
            </form>
        <?php } else { ?>
            <p><em>Nessuna copia disponibile</em></p>
        <?php } ?>
    <?php } ?>

    <div class="nav">
        <a href="libri.php">Torna al catalogo</a>
        &nbsp;|&nbsp;
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
