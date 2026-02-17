<?php
    session_start();
    if (!isset($_SESSION["logged"]) || $_SESSION["logged"] !== true) {
        header("Location: login.php");
        exit();
    }

    include_once("db_common.php");

    $conn = new mysqli($servername, $username, $password, $database);
    if($conn -> connect_error){
        die("Connessione fallita: " . $conn->connect_error);
    }

    echo "<h1>BiblioTech</h1>";
    echo "<h2>- - - I MIEI PRESTITI - - -</h2>";

    $id_utente = $_SESSION["id"];
    $stmt = $conn -> prepare("SELECT p.id, p.data_inizio, l.titolo, l.autore 
                              FROM prestiti p 
                              JOIN libri l ON l.id = p.id_libro 
                              WHERE p.id_utente = ? AND p.data_fine IS NULL");
    $stmt -> bind_param("i", $id_utente);
    $stmt -> execute();
    $result = $stmt -> get_result();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I miei prestiti - BiblioTech</title>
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
    <h2>- - - I MIEI PRESTITI - - -</h2>

    <div class="nav">
        <p>Ciao <?php echo $_SESSION["nome"]; ?>!
        &nbsp;|&nbsp;
        <a href="libri.php">Catalogo</a>
        &nbsp;|&nbsp;
        <a href="logout.php">Logout</a></p>
    </div>
    <table border="1">
        <tr>
            <th>Titolo</th>
            <th>Autore</th>
            <th>Data prestito</th>
        </tr>
        <?php
            while($row = $result -> fetch_array()){
        ?>
        <tr>
            <td>
                <?php echo $row["titolo"] ?>
            </td>
            <td>
                <?php echo $row["autore"] ?>
            </td>
            <td>
                <?php echo $row["data_inizio"] ?>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>
