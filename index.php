<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $error_message = null;
        if(empty($_POST["jmeno"])) {
            $error_message .= "Jmeno neni vyplněno <br>";
        }

        if(empty($_POST["prijmeni"])) {
            $error_message .= "Prijmeni neni vyplněno <br>";
        }

        if(empty($_POST["email"])) {
            $error_message .= "email neni vyplněn <br>";
        }

        if(!preg_match('/^\\S+@\\S+\\.\\S+$/', $_POST["email"])) {
            $error_message .= "email neni ve správném formátu <br>";
        }

        //ctrl alt W
        if(empty($_POST["heslo"] || empty($_POST["heslo_znovu"]))){
            $error_message .= "Heslo nebo heslo znovu není vyplněno <br>";
        }

        if($_POST["heslo"] != $_POST["heslo_znovu"]){
            $error_message .= "Hesla se neshodují <br>";
        }

        if($error_message == null){
            try {
                $conn = new PDO("mysql:host=localhost;port=3307;dbname=novak", "novak", "heslo123");
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "Connected successfully";
            } catch(PDOException $e) {
                echo "Connection failed: " . $e->getMessage();
            }

            $jmeno = $_POST["jmeno"];
            $prijmeni = $_POST["prijmeni"];

            $hesloSalt = $_POST["heslo"] . "SupertajnaSul";

            $heslo_hashed = password_hash($hesloSalt, PASSWORD_DEFAULT);
            $email = $_POST["email"];

            try {
                $sql = "INSERT INTO users (firstname, lastname, password, email) VALUES ('$jmeno', '$prijmeni', '$heslo_hashed', '$email')";
                $conn->exec($sql);
                echo "Uživatel úspěšně registrovaný";
            } catch(PDOException $e) {
                echo $sql . "<br>" . $e->getMessage();
            }

            $conn = null;
        }else {
            echo $error_message;
        }

    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Registrace</h1>
    <form method="POST">
        <label>Jmeno:
            <input name="jmeno" type="text" required>
        </label>
        <br>
        <label>Prijmeni:
            <input name="prijmeni" type="text" required>
        </label>
        <br>
        <label>Email:
            <input name="email" type="email" required>
        </label>
        <br>
        <label>Heslo:
            <input name="heslo" type="password" required>
        </label>
        <br>
        <label>Heslo znovu:
            <input name="heslo_znovu" type="password" required>
        </label>
        <br>
        <input type="submit">
    </form>
<a href="login.php">Login</a>
</body>
</html>