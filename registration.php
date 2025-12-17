<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["fullname"];
    $gender = $_POST["gender"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    $error = [];

    if (empty($name)) {
        $error[] = "Name field cannot be empty.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Invalid email format.";
    }
    if (empty($gender)) {
        $error[] = "Gender field cannot be empty.";
    }
    if (strlen($password) < 6) {
        $error[] = "Minimum length of password must be 6.";
    }
    if ($password !== $confirmPassword) {
        $error[] = "Password did not match.";
    }

    if (!empty($error)) {
        foreach ($error as $err) {
            echo $err . "<br>";
        }
        echo "<a href='index.html'>GO BACK</a>";
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $file = "users.json";

    $users = [];

    if (file_exists($file)) {
        $users = json_decode(file_get_contents($file), true);
    }

    $users[] = [
        "Full Name" => $name,
        "Gender" => $gender,
        "email" => $email,
        "password" => $hashedPassword
    ];

    if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
        echo "Registration Successful<br>";
        echo "<a href='index.html'>GO BACK</a>";
    }
}
?>
