<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

switch ($method) {
    case 'GET':
        $stmt = $pdo->query('SELECT * FROM portfolios ORDER BY id');
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $data = getInput();
        $stmt = $pdo->prepare('INSERT INTO portfolios (code, name) VALUES (?, ?)');
        $stmt->execute([$data['code'], $data['name']]);
        echo json_encode([
            'id'   => (int)$pdo->lastInsertId(),
            'code' => $data['code'],
            'name' => $data['name']
        ]);
        break;

    case 'PUT':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $data = getInput();
        $stmt = $pdo->prepare('UPDATE portfolios SET code=?, name=? WHERE id=?');
        $stmt->execute([$data['code'], $data['name'], $id]);
        echo json_encode(['id' => $id, 'code' => $data['code'], 'name' => $data['name']]);
        break;

    case 'DELETE':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $stmt = $pdo->prepare('DELETE FROM portfolios WHERE id=?');
        $stmt->execute([$id]);
        echo json_encode(['ok' => true]);
        break;
}
?>
