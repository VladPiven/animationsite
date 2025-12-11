<?php
date_default_timezone_set('Europe/Kiev');
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$events = json_decode(file_get_contents('events.json'), true) ?? [];
$input['serverTime'] = time() * 1000;
$events[] = $input;
file_put_contents('events.json', json_encode($events));
echo json_encode(['success' => true]);
?>