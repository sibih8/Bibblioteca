<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = trim($_POST["nome"] ?? '');
        $cognome = trim($_POST["cognome"] ?? '');
        $email = trim($_POST["email"] ?? '');
        $user_password = $_POST["password"] ?? '';
        $conf_password = $_POST["conf_password"] ?? '';

        $errore = "";

        if (empty($nome) || empty($cognome) || empty($email) || empty($user_password)) {
            $errore = "Riempi tutti i campi!";
        } else if ($user_password !== $conf_password) {
            $errore = "Le password non corrispondono!";
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errore = "Email non valida!";
        } else {
            include_once("db_common.php");
            $conn = new mysqli($servername, $username, $password, $database);

            if ($conn->connect_error) {
                $errore = "Connessione DB fallita: " . $conn->connect_error;
            } else {
                $stmt = $conn->prepare("SELECT email FROM utenti WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errore = "Questa email è già registrata!";
                } else {
                    $pass_hash = password_hash($user_password, PASSWORD_BCRYPT);
                    $insert = $conn->prepare("INSERT INTO utenti (nome, cognome, email, password, ruolo) VALUES (?, ?, ?, ?, 'studente')");
                    $insert->bind_param("ssss", $nome, $cognome, $email, $pass_hash);
                    if ($insert->execute()) {
                        $successo = "Registrazione ok! Accedi ora.";
                    } else {
                        $errore = "Errore: " . $conn->error;
                    }
                    $insert->close();
                }

                $stmt->close();
                $conn->close();
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Registrazione - BiblioTech</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 400px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .errore {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
        .successo {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }
        .link {
            text-align: center;
            margin-top: 20px;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrazione BiblioTech</h1>
        
        <?php if (!empty($errore)) { ?>
            <div class="errore"><?php echo $errore; ?></div>
        <?php } ?>

        <?php if (!empty($successo)) { ?>
            <div class="successo"><?php echo $successo; ?></div>
            <div class="link"><a href="login.php">Vai al login</a></div>
        <?php } else { ?>
            <form method="POST">
                <input type="text" name="nome" placeholder="Nome" required>
                <input type="text" name="cognome" placeholder="Cognome" required>
                <input type="email" name="email" placeholder="Email Scuola" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="conf_password" placeholder="Conferma Password" required>

                <input type="submit" value="Registrati">
            </form>

            <div class="link">Hai già un account? <a href="login.php">Login qui</a></div>
        <?php } ?>
    </div>
</body>
</html>
