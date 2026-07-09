<?php

include "config/db.php";

$name = "Administrator";
$email = "admin@pizza.com";
$password = "admin123";
$role = "admin";


$check = $pdo->prepare(
    "SELECT id FROM users WHERE email = ?"
);

$check->execute([$email]);


if ($check->fetch()) {

    echo "Admin already exists!";

} else {

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare(
        "INSERT INTO users
        (name, email, password, role)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $name,
        $email,
        $hashedPassword,
        $role
    ]);

    echo "Admin Created Successfully!";

}

?>