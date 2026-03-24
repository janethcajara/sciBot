<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

Session::start();
Session::requireLogin();

header('Content-Type: application/json');

$query = $_POST['query'] ?? '';
$user_role = Session::getUserRole();

if (empty($query)) {
    echo json_encode([]);
    exit;
}

$results = Functions::searchTopics($query, $user_role);

echo json_encode($results);
?>
