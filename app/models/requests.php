<?php

function request_create(int $userId, array $chosen): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare("INSERT INTO requests (user_id) VALUES (:uid)")->execute(['uid' => $userId]);
        $requestId = (int) $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO request_items (request_id, item_id, quantity) VALUES (:r, :i, :q)");
        foreach ($chosen as $itemId => $qty) {
            $stmt->execute(['r' => $requestId, 'i' => $itemId, 'q' => $qty]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function request_find(int $id): ?array
{
    $stmt = db()->prepare(
        "SELECT r.id, r.user_id, r.status, r.created_at, u.name AS user_name
         FROM requests r JOIN users u ON u.id = r.user_id
         WHERE r.id = :id"
    );
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

function request_lines(int $id): array
{
    $stmt = db()->prepare(
        "SELECT i.name, c.name AS category, ri.quantity
         FROM request_items ri
         JOIN items i ON i.id = ri.item_id
         JOIN categories c ON c.id = i.category_id
         WHERE ri.request_id = :id
         ORDER BY c.name, i.name"
    );
    $stmt->execute(['id' => $id]);
    return $stmt->fetchAll();
}

function requests_for_user(int $userId): array
{
    $stmt = db()->prepare(
        "SELECT r.id, r.created_at, r.status, COALESCE(SUM(ri.quantity), 0) AS total
         FROM requests r
         LEFT JOIN request_items ri ON ri.request_id = r.id
         WHERE r.user_id = :uid
         GROUP BY r.id, r.created_at, r.status
         ORDER BY r.created_at DESC"
    );
    $stmt->execute(['uid' => $userId]);
    return $stmt->fetchAll();
}

function requests_in_range(string $from = '', string $to = ''): array
{
    $sql = "SELECT r.id, u.name AS user_name, u.email, r.created_at, r.status,
                   COALESCE(SUM(ri.quantity), 0) AS total
            FROM requests r
            JOIN users u ON u.id = r.user_id
            LEFT JOIN request_items ri ON ri.request_id = r.id
            WHERE 1 = 1";
    $params = [];
    if ($from !== '') {
        $sql .= " AND r.created_at >= :from";
        $params['from'] = $from . ' 00:00:00';
    }
    if ($to !== '') {
        $sql .= " AND r.created_at <= :to";
        $params['to'] = $to . ' 23:59:59';
    }
    $sql .= " GROUP BY r.id, u.name, u.email, r.created_at, r.status ORDER BY r.created_at DESC";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function request_decide(int $id, string $action): ?string
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT status FROM requests WHERE id = :id FOR UPDATE");
        $stmt->execute(['id' => $id]);
        if ($stmt->fetchColumn() !== 'pending') {
            $pdo->rollBack();
            return 'Solicitarea nu poate fi modificată.';
        }

        if ($action === 'approve') {
            $lines = $pdo->prepare("SELECT item_id, quantity FROM request_items WHERE request_id = :id");
            $lines->execute(['id' => $id]);
            $update = $pdo->prepare("UPDATE items SET quantity = quantity - :q WHERE id = :i AND quantity >= :q2");
            foreach ($lines->fetchAll() as $line) {
                $update->execute(['q' => $line['quantity'], 'i' => $line['item_id'], 'q2' => $line['quantity']]);
                if ($update->rowCount() === 0) {
                    $pdo->rollBack();
                    return 'Cantitatea disponibilă nu este suficientă pentru această solicitare.';
                }
            }
        }

        $status = $action === 'approve' ? 'approved' : 'rejected';
        $pdo->prepare("UPDATE requests SET status = :s WHERE id = :id")->execute(['s' => $status, 'id' => $id]);
        $pdo->commit();
        return null;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
