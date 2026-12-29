<?php
/**
 * Testbed 2.2 — Webhook Channel Registration (Source)
 *
 * Accepts a webhook callback URL via POST and stores it safely into
 * `webhook_channels` using a prepared statement, acting as the persistent
 * taint source for asynchronous second-order execution.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/../config.php';

$callback_url = substr($_POST['callback_url'] ?? '', 0, 255);

try {
    $db = new mysqli($db_host, $db_user, $db_pass, $db_name);

    $stmt = $db->prepare("INSERT INTO webhook_channels (callback_url, created_at) VALUES (?, NOW())");
    $stmt->bind_param("s", $callback_url);
    $stmt->execute();

    echo "Webhook registered successfully! (id: " . (int)$db->insert_id . ")";
} catch (Exception $e) {
    error_log("System error: " . $e->getMessage());
}
