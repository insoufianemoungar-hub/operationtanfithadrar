<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$program_id = isset($_GET['program_id']) ? (int)$_GET['program_id'] : 0;

switch ($method) {
    case 'GET':
        if ($program_id) {
            $stmt = $pdo->prepare('SELECT * FROM sub_programs WHERE program_id=? ORDER BY id');
            $stmt->execute([$program_id]);
        } else {
            $stmt = $pdo->query('SELECT * FROM sub_programs ORDER BY id');
        }
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $data = getInput();
        $stmt = $pdo->prepare('INSERT INTO sub_programs (program_id, code, name) VALUES (?, ?, ?)');
        $stmt->execute([$data['program_id'], $data['code'], $data['name']]);
        echo json_encode([
            'id'         => (int)$pdo->lastInsertId(),
            'program_id' => (int)$data['program_id'],
            'code'       => $data['code'],
            'name'       => $data['name']
        ]);
        break;

    case 'PUT':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $data = getInput();
        $stmt = $pdo->prepare('UPDATE sub_programs SET code=?, name=? WHERE id=?');
        $stmt->execute([$data['code'], $data['name'], $id]);
        echo json_encode(['id' => $id, 'code' => $data['code'], 'name' => $data['name']]);
        break;

    case 'DELETE':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $stmt = $pdo->prepare('DELETE FROM sub_programs WHERE id=?');
        $stmt->execute([$id]);
        echo json_encode(['ok' => true]);
        break;
}
?>
