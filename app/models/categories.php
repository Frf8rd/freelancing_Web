<?php

function category_find(int $id): ?array
{
    $stmt = db()->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

function categories_all(): array
{
    return db()->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
}

function categories_with_count(): array
{
    return db()->query(
        "SELECT c.id, c.name, COUNT(i.id) AS total
         FROM categories c
         LEFT JOIN items i ON i.category_id = c.id
         GROUP BY c.id, c.name
         ORDER BY c.name"
    )->fetchAll();
}

function category_create(string $name): void
{
    db()->prepare("INSERT INTO categories (name) VALUES (:n)")->execute(['n' => $name]);
}

function category_update(int $id, string $name): void
{
    db()->prepare("UPDATE categories SET name = :n WHERE id = :id")->execute(['n' => $name, 'id' => $id]);
}
