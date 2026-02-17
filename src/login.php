<?php
    session_start();
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST["email"] ?? '';
        $pass = $_POST["password"] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email non valida";
        } else {
            include_once("db_common.php");
            $conn = new mysqli($servername, $username, $password, $database);
            if($conn -> connect_error){
                die("Connessione fallita: " . $conn -> connect_error);
            }

            $stmt = $conn->prepare("SELECT id, nome, cognome, password, ruolo FROM utenti WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $utente = $result->fetch_assoc();
            $stmt->close();
            $conn->close();

            if ($utente && password_verify($pass, $utente["password"])) {
                session_regenerate_id(true);
                $_SESSION["logged"] = true;
                $_SESSION["id"] = $utente["id"];
                $_SESSION["nome"] = $utente["nome"];
                $_SESSION["cognome"] = $utente["cognome"];
                $_SESSION["ruolo"] = $utente["ruolo"];
                
                if ($utente["ruolo"] === "bibliotecario") {
                    header("Location: gestione_restituzioni.php");
                } else {
                    header("Location: libri.php");
                }
                exit();
            } else {
                $error = "Email o password errati";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - BiblioTech</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 400px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h1 {
            text-align: center;
            color: #333;
            font-size: 24px;
        }
        
        .error {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            border-left: 4px solid #c62828;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
            font-size: 14px;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }
        
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 3px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>BiblioTech</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <input type="submit" value="Accedi">
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Non hai un account? <a href="registrazione.php" style="color: #4CAF50;">Registrati qui</a>
        </p>
    </div>
</body>
</html>
