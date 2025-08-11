<?php
// index.php
require_once __DIR__ . '/includes/functions.php';

if (isset($_GET['session_id']) && !empty($_GET['session_id'])) {
    $sessionId = $_GET['session_id'];
    header("Location: pages/login.php?session_id=$sessionId");
    exit;
}

// Otherwise create a new session ID
$newSessionId = uniqid('sess_', true);
header("Location: pages/login.php?session_id=$newSessionId");
exit;
