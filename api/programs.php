<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$portfolio_id = isset($_GET['portfolio_id']) ? (int)$_GET['portfolio_id'] : 0;

switch ($method) {
    case 'GET':
        if ($portfolio_id) {
            $stmt = $pdo->prepare('SELECT * FROM programs WHERE portfolio_id=? ORDER BY id');
            $stmt->execute([$portfolio_id]);
        } else {
            $stmt = $pdo->query('SELECT * FROM programs ORDER BY id');
        }
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $data = getInput();
        $stmt = $pdo->prepare('INSERT INTO programs (portfolio_id, code, name) VALUES (?, ?, ?)');
        $stmt->execute([$data['portfolio_id'], $data['code'], $data['name']]);
        echo json_encode([
            'id'           => (int)$pdo->lastInsertId(),
            'portfolio_id' => (int)$data['portfolio_id'],
            'code'         => $data['code'],
            'name'         => $data['name']
        ]);
        break;

    case 'PUT':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $data = getInput();
        $stmt = $pdo->prepare('UPDATE programs SET code=?, name=? WHERE id=?');
        $stmt->execute([$data['code'], $data['name'], $id]);
        echo json_encode(['id' => $id, 'code' => $data['code'], 'name' => $data['name']]);
        break;

    case 'DELETE':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $stmt = $pdo->prepare('DELETE FROM programs WHERE id=?');
        $stmt->execute([$id]);
        echo json_encode(['ok' => true]);
        break;
}
?>
