<?php
/**
 * Testbed 2.2 — Alert Dispatch Outbox (Sink)
 *
 * Retrieves the stored `callback_url` by `id` from `webhook_channels` and
 * enqueues a delivery job into `alert_outbox` via an asynchronous INSERT
 * query (`MYSQLI_ASYNC`) without reaping the result, triggering a silent
 * second-order SQL injection trapped in the socket buffer.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/../config.php';

$db = new mysqli($db_host, $db_user, $db_pass, $db_name);

$id = (int)($_GET['id'] ?? 0);
$result = $db->query("SELECT callback_url FROM webhook_channels WHERE id = $id");

if ($result->num_rows === 0) {
    exit;
}

$row = $result->fetch_assoc();
$callback_url = $row['callback_url'] ?? '';

$sql = "INSERT INTO alert_outbox (channel_id, target_endpoint, delivery_status, queued_at) "
     . "VALUES ($id, '$callback_url', 'QUEUED', NOW())";
$db->query($sql, MYSQLI_ASYNC);

echo "Alert queued for dispatch! (HTTP 200 OK)";
