<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $hesloSalt = $_POST["password"] . "SupertajnaSul";

    try {
        $conn = new PDO("mysql:host=localhost;port=3307;dbname=novak", "novak", "heslo123");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $statement = $conn->prepare("SELECT id, firstname, lastname, password FROM users WHERE email = :email");
        $statement->execute([':email' => $email]);
        $user = $statement->fetch();

        print_r($user);

        if ($user) {
            if (password_verify($hesloSalt, $user['password'])) {
                echo "Přihlášení úspěšné!";
            } else {
                echo "Špatné heslo!";
            }
        } else {
            echo "Uživatel s tímto e-mailem neexistuje!";
        }

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>
<body>
<h1>Přihlášení</h1>
<form method="post">
    <label>Email:
        <input type="email" name="email" required>
    </label>
    <br>
    <label>Heslo:
        <input type="password" name="password" required>
    </label>
    <br>
    <input type="submit" value="Přihlásit se">
</form>
</body>
</html>