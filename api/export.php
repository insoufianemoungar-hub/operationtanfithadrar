<?php
require_once 'config.php';

$stmt = $pdo->query("
    SELECT
        p.code  AS portfolio_code,  p.name  AS portfolio_name,
        pr.code AS program_code,    pr.name AS program_name,
        sp.code AS sub_program_code, sp.name AS sub_program_name,
        o.op_number, o.name AS operation_name,
        o.amount, o.paid_amount, o.progress_percentage, o.location
    FROM operations o
    JOIN sub_programs sp ON o.sub_program_id = sp.id
    JOIN programs pr     ON sp.program_id    = pr.id
    JOIN portfolios p    ON pr.portfolio_id  = p.id
    ORDER BY p.code, pr.code, sp.code, o.id
");

echo json_encode($stmt->fetchAll());
?>
