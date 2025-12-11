<?php
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$batch = json_decode(file_get_contents('batch.json'), true) ?? [];
$batch = array_merge($batch, $input);
file_put_contents('batch.json', json_encode($batch));
echo json_encode(['success' => true]);
?>