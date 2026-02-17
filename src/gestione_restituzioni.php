<?php
    session_start();
    if (!isset($_SESSION["logged"]) || $_SESSION["logged"] !== true) {
        header("Location: login.php");
        exit();
    }

    if ($_SESSION["ruolo"] != "bibliotecario") {
        header("Location: libri.php");
        exit();
    }

    include_once("db_common.php");

    $conn = new mysqli($servername, $username, $password, $database);
    if($conn -> connect_error){
        die("Connessione fallita: " . $conn->connect_error);
    }

    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_prestito"])){
        $id_prestito_raw = $_POST["id_prestito"];
        $id_libro_raw = $_POST["id_libro"] ?? null;
        $oggi = date("Y-m-d");

        if (!ctype_digit((string)$id_prestito_raw) || !ctype_digit((string)$id_libro_raw)) {
            header("Location: gestione_restituzioni.php");
            exit();
        }

        $id_prestito = (int)$id_prestito_raw;
        $id_libro = (int)$id_libro_raw;

        $stmt = $conn->prepare("UPDATE prestiti SET data_fine = ? WHERE id = ?");
        $stmt->bind_param("si", $oggi, $id_prestito);
        $stmt->execute();
        $stmt->close();

        $stmt2 = $conn->prepare("UPDATE libri SET copie_disponibili = copie_disponibili + 1 WHERE id = ?");
        $stmt2->bind_param("i", $id_libro);
        $stmt2->execute();
        $stmt2->close();

        header("Location: gestione_restituzioni.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Restituzioni - BiblioTech</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        h1, h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #4CAF50;
            color: white;
        }
        table tr:hover {
            background-color: #f5f5f5;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .nav {
            margin-bottom: 20px;
            padding: 10px;
            background: white;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <h1>BiblioTech</h1>
    <h2>- - - GESTIONE RESTITUZIONI - - -</h2>

    <div class="nav">
        <p>Bibliotecario: <?php echo $_SESSION["nome"]; ?>
        &nbsp;|&nbsp;
        <a href="libri.php">Catalogo</a>
        &nbsp;|&nbsp;
        <a href="logout.php">Logout</a></p>
    </div>

    <?php
        $q = "SELECT p.id, p.data_inizio, u.nome, u.cognome, u.email, l.id AS id_libro, l.titolo, l.autore 
              FROM prestiti p 
              JOIN utenti u ON u.id = p.id_utente 
              JOIN libri l ON l.id = p.id_libro 
              WHERE p.data_fine IS NULL 
              ORDER BY p.data_inizio ASC;";
        $result = $conn -> query($q);
    ?>
    <table border="1">
        <tr>
            <th>#</th>
            <th>Studente</th>
            <th>Email</th>
            <th>Libro</th>
            <th>Autore</th>
            <th>Data Prestito</th>
            <th>Azione</th>
        </tr>
        <?php
            while($row = $result -> fetch_array()){
        ?>
        <tr>
            <td>
                <?php echo $row["id"] ?>
            </td>
            <td>
                <?php echo $row["nome"] . " " . $row["cognome"] ?>
            </td>
            <td>
                <?php echo $row["email"] ?>
            </td>
            <td>
                <?php echo $row["titolo"] ?>
            </td>
            <td>
                <?php echo $row["autore"] ?>
            </td>
            <td>
                <?php echo $row["data_inizio"] ?>
            </td>
            <td>
                <form method="post" action="gestione_restituzioni.php">
                <input type="hidden" name="id_prestito" value="<?php echo $row["id"]?>"/>
                <input type="hidden" name="id_libro" value="<?php echo $row["id_libro"]?>"/>
                <input type="submit" value="Restituisci"/>
                </form>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>
