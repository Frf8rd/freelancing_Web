<?php

function item_find(int $id): ?array
{
    $stmt = db()->prepare("SELECT * FROM items WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

function items_active(string $search = ''): array
{
    $stmt = db()->prepare(
        "SELECT i.id, i.name, i.description, i.quantity, c.name AS category
         FROM items i
         JOIN categories c ON c.id = i.category_id
         WHERE i.is_active = 1
           AND (:q1 = '' OR i.name LIKE :q2 OR c.name LIKE :q3 OR i.description LIKE :q4)
         ORDER BY c.name, i.name"
    );
    $like = '%' . $search . '%';
    $stmt->execute(['q1' => $search, 'q2' => $like, 'q3' => $like, 'q4' => $like]);
    return $stmt->fetchAll();
}

function items_all(): array
{
    return db()->query(
        "SELECT i.id, i.name, i.quantity, i.is_active, c.name AS category
         FROM items i JOIN categories c ON c.id = i.category_id
         ORDER BY c.name, i.name"
    )->fetchAll();
}

function item_create(array $d): void
{
    db()->prepare(
        "INSERT INTO items (category_id, name, description, quantity, is_active)
         VALUES (:c, :n, :d, :q, :a)"
    )->execute([
        'c' => $d['category_id'], 'n' => $d['name'], 'd' => $d['description'],
        'q' => (int) $d['quantity'], 'a' => $d['is_active'],
    ]);
}

function item_update(int $id, array $d): void
{
    db()->prepare(
        "UPDATE items SET category_id = :c, name = :n, description = :d, quantity = :q, is_active = :a
         WHERE id = :id"
    )->execute([
        'c' => $d['category_id'], 'n' => $d['name'], 'd' => $d['description'],
        'q' => (int) $d['quantity'], 'a' => $d['is_active'], 'id' => $id,
    ]);
}

function item_toggle(int $id): void
{
    db()->prepare("UPDATE items SET is_active = 1 - is_active WHERE id = :id")->execute(['id' => $id]);
}

function item_used_in_requests(int $id): bool
{
    $stmt = db()->prepare("SELECT COUNT(*) FROM request_items WHERE item_id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetchColumn() > 0;
}

function item_delete(int $id): void
{
    db()->prepare("DELETE FROM items WHERE id = :id")->execute(['id' => $id]);
}
