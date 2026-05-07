<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sub_program_id = isset($_GET['sub_program_id']) ? (int)$_GET['sub_program_id'] : 0;
$search = isset($_GET['search']) ? $_GET['search'] : '';

switch ($method) {
    case 'GET':
        if ($id) {
            // عرض عملية واحدة مع صورها
            $stmt = $pdo->prepare('SELECT * FROM operations WHERE id=?');
            $stmt->execute([$id]);
            $op = $stmt->fetch();
            if ($op) {
                $imgStmt = $pdo->prepare('SELECT id, image_data FROM operation_images WHERE operation_id=?');
                $imgStmt->execute([$id]);
                $op['images'] = $imgStmt->fetchAll();
            }
            echo json_encode($op ?: null);
        } else {
            // عرض الكل مع تصفية
            $sql = 'SELECT * FROM operations';
            $params = [];
            $conds = [];

            if ($sub_program_id) {
                $conds[] = 'sub_program_id=?';
                $params[] = $sub_program_id;
            }
            if ($search) {
                $conds[] = '(name LIKE ? OR op_number LIKE ?)';
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            if (!empty($conds)) {
                $sql .= ' WHERE ' . implode(' AND ', $conds);
            }
            $sql .= ' ORDER BY id DESC';

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $ops = $stmt->fetchAll();

            // إضافة الصور لكل عملية
            foreach ($ops as &$op) {
                $imgStmt = $pdo->prepare('SELECT image_data FROM operation_images WHERE operation_id=?');
                $imgStmt->execute([$op['id']]);
                $op['images'] = array_column($imgStmt->fetchAll(), 'image_data');
            }

            echo json_encode($ops);
        }
        break;

    case 'POST':
        $data = getInput();
        $stmt = $pdo->prepare(
            'INSERT INTO operations (sub_program_id, op_number, name, amount, paid_amount, progress_percentage, location)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['sub_program_id'],
            $data['op_number'],
            $data['name'],
            $data['amount'] ?? 0,
            $data['paid_amount'] ?? 0,
            $data['progress_percentage'] ?? 0,
            $data['location'] ?? ''
        ]);
        $opId = (int)$pdo->lastInsertId();

        // حفظ الصور
        if (!empty($data['images'])) {
            $imgStmt = $pdo->prepare('INSERT INTO operation_images (operation_id, image_data) VALUES (?, ?)');
            foreach ($data['images'] as $img) {
                $imgStmt->execute([$opId, $img]);
            }
        }

        echo json_encode([
            'id' => $opId,
            'sub_program_id' => (int)$data['sub_program_id'],
            'op_number' => $data['op_number'],
            'name' => $data['name'],
            'amount' => (float)($data['amount'] ?? 0),
            'paid_amount' => (float)($data['paid_amount'] ?? 0),
            'progress_percentage' => (float)($data['progress_percentage'] ?? 0),
            'location' => $data['location'] ?? '',
            'images' => $data['images'] ?? []
        ]);
        break;

    case 'PUT':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $data = getInput();
        $stmt = $pdo->prepare(
            'UPDATE operations SET op_number=?, name=?, amount=?, paid_amount=?, progress_percentage=?, location=? WHERE id=?'
        );
        $stmt->execute([
            $data['op_number'],
            $data['name'],
            $data['amount'] ?? 0,
            $data['paid_amount'] ?? 0,
            $data['progress_percentage'] ?? 0,
            $data['location'] ?? '',
            $id
        ]);

        // تحديث الصور
        if (isset($data['images'])) {
            $pdo->prepare('DELETE FROM operation_images WHERE operation_id=?')->execute([$id]);
            $imgStmt = $pdo->prepare('INSERT INTO operation_images (operation_id, image_data) VALUES (?, ?)');
            foreach ($data['images'] as $img) {
                $imgStmt->execute([$id, $img]);
            }
        }

        echo json_encode(['ok' => true]);
        break;

    case 'DELETE':
        if (!$id) { echo json_encode(['error' => 'id مطلوب']); break; }
        $stmt = $pdo->prepare('DELETE FROM operations WHERE id=?');
        $stmt->execute([$id]);
        echo json_encode(['ok' => true]);
        break;
}
?>
