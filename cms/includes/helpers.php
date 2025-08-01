<?php
// helpers.php

function log_action($pdo, $userId, $action, $description = null) {
    $stmt = $pdo->prepare("INSERT INTO logs (user_id, action, description) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $action, $description]);
}
