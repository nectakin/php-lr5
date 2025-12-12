<?php
date_default_timezone_set("Europe/Kiev");
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Invalid method"]);
    exit;
}

if (!isset($_POST["data"])) {
    http_response_code(400);
    echo json_encode(["error" => "No data"]);
    exit;
}

$payload = json_decode($_POST["data"], true);
if (!$payload || !isset($payload["events"])) {
    http_response_code(400);
    echo json_encode(["error" => "Bad JSON"]);
    exit;
}

$batch = [];
foreach ($payload["events"] as $ev) {
    $batch[] = [
        "id" => $ev["id"] ?? null,
        "message" => $ev["message"] ?? "",
        "timestamp" => $ev["timestamp"] ?? "",
        "batchServerTime" => date("c")
    ];
}

$file = __DIR__ . "/events_batch.json";
$stored = [];

if (file_exists($file)) {
    $parsed = json_decode(file_get_contents($file), true);
    if (is_array($parsed)) $stored = $parsed;
}

$stored = array_merge($stored, $batch);

file_put_contents($file, json_encode($stored, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(["status" => "BATCH_OK"]);
