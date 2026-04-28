<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        print_r($_POST);
        $hesloSalt = $_POST["password"] . "SupertajnaSul";
        $hashed_heslo = password_hash($hesloSalt, PASSWORD_DEFAULT);
        $email = $_POST["email"];

        try {
            $conn = new PDO("mysql:host=localhost;port=3307;dbname=novak", "novak", "heslo123");
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


            $statement = $conn->prepare("SELECT * FROM users");
            //$statement = $conn->prepare("SELECT id, firstname, lastname FROM users WHERE email = :email AND password = :password");
            //$statement->execute(array(':email' => $email, ':password' => $hashed_heslo));
            $row = $statement->fetch();

            print_r($row);

        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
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
    <title>Login</title>
</head>
<body>
    <form method="post">
        <label>Email:
            <input type="email" name="email">
        </label>
        <br>
        <label>Heslo:
            <input type="password" name="password">
        </label>
        <br>
        <input type="submit">
    </form>
</body>
</html>