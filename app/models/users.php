<?php

function user_find_by_email(string $email): ?array
{
    $stmt = db()->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch() ?: null;
}

function user_create(string $name, string $email, string $password): int
{
    $stmt = db()->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    return (int) db()->lastInsertId();
}
