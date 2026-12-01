<?php

function report_by_status(): array
{
    return db()->query("SELECT status, COUNT(*) AS total FROM requests GROUP BY status ORDER BY status")->fetchAll();
}

function report_top_items(): array
{
    return db()->query(
        "SELECT i.name, SUM(ri.quantity) AS total
         FROM request_items ri
         JOIN requests r ON r.id = ri.request_id AND r.status = 'approved'
         JOIN items i ON i.id = ri.item_id
         GROUP BY i.id, i.name
         ORDER BY total DESC
         LIMIT 5"
    )->fetchAll();
}

function report_user_activity(): array
{
    return db()->query(
        "SELECT u.name, COUNT(r.id) AS total
         FROM users u
         LEFT JOIN requests r ON r.user_id = u.id
         GROUP BY u.id, u.name
         ORDER BY total DESC, u.name"
    )->fetchAll();
}

function report_unavailable(): array
{
    return db()->query(
        "SELECT c.name AS category, i.name, i.quantity
         FROM items i JOIN categories c ON c.id = i.category_id
         WHERE i.quantity = 0
         ORDER BY c.name, i.name"
    )->fetchAll();
}
