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

    echo "<h1>BiblioTech</h1>";
    echo "<h2>- - - CATALOGO LIBRI - - -</h2>";
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo - BiblioTech</title>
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
    <h2>- - - CATALOGO LIBRI - - -</h2>

    <div class="nav">
        <p>Ciao <?php echo $_SESSION["nome"]; ?>! (<?php echo $_SESSION["ruolo"]; ?>)
        &nbsp;|&nbsp;
        <?php if ($_SESSION["ruolo"] == "studente") { ?>
            <a href="prestiti.php">I miei prestiti</a> |
        <?php } else { ?>
            <a href="gestione_restituzioni.php">Gestione Restituzioni</a> |
        <?php } ?>
        <a href="logout.php">Logout</a></p>
    </div>

    <?php
        $q = "SELECT * FROM libri ORDER BY titolo ASC;";
        $result = $conn -> query($q);
    ?>
    <table border="1">
        <tr>
            <th>Titolo</th>
            <th>Autore</th>
            <th>ISBN</th>
            <th>Copie totali</th>
            <th>Disponibili</th>
            <?php if ($_SESSION["ruolo"] == "studente") { echo "<th>Azione</th>"; } ?>
        </tr>
        <?php
            while($row = $result -> fetch_array()){
        ?>
        <tr>
            <td>
                <a href="libro.php?id=<?php echo $row['id']; ?>"><?php echo $row["titolo"] ?></a>
            </td>
            <td>
                <?php echo $row["autore"] ?>
            </td>
            <td>
                <?php echo $row["isbn"] ?>
            </td>
            <td>
                <?php echo $row["copie_totali"] ?>
            </td>
            <td>
                <?php echo $row["copie_disponibili"] ?>
            </td>
            <?php if ($_SESSION["ruolo"] == "studente") { ?>
            <td>
                <?php if ($row["copie_disponibili"] > 0) { ?>
                    <form method="post" action="prestito_azione.php">
                    <input type="hidden" name="id_libro" value="<?php echo $row["id"]?>"/>
                    <input type="submit" value="Prendi in prestito"/>
                    </form>
                <?php } else { ?>
                    <em>non disponibile</em>
                <?php } ?>
            </td>
            <?php } ?>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>
