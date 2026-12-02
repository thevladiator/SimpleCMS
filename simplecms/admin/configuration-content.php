<?php

require_once dirname(__DIR__) . '/generator/config/Config.php';

header('Content-Type: application/json; charset=utf-8');

function respondConfiguration(int $status, array $body): void {
  http_response_code($status);
  echo json_encode($body);
  exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$payload = [];
if ($method === 'POST') {
  $payload = json_decode(file_get_contents('php://input'), true);
  if (!is_array($payload)) {
    respondConfiguration(400, ['error' => 'Invalid request body.']);
  }
} elseif ($method !== 'GET') {
  header('Allow: GET, POST');
  respondConfiguration(405, ['error' => 'Method not allowed.']);
}

$fileKey = $method === 'POST' ? ($payload['file'] ?? null) : ($_GET['file'] ?? null);
if (!is_string($fileKey)) {
  respondConfiguration(400, ['error' => 'A valid file name is required.']);
}

$config = new Config();
$allowedFiles = [
  'database' => $config->DATABASE_LOCATION,
  'styles' => $config->CONTENT_ROOT . '/styles/site.css',
  'properties' => $config->CONTENT_ROOT . '/config/config.properties'
];
if (!array_key_exists($fileKey, $allowedFiles)) {
  respondConfiguration(404, ['error' => 'File not found.']);
}

$filePath = $allowedFiles[$fileKey];
if ($method === 'GET') {
  if (!is_file($filePath) || !is_readable($filePath)) {
    respondConfiguration(404, ['error' => 'File does not exist or cannot be read.']);
  }
  $content = file_get_contents($filePath);
  if ($content === false) {
    respondConfiguration(500, ['error' => 'Unable to read file.']);
  }
  respondConfiguration(200, ['content' => $content]);
}

$content = $payload['content'] ?? null;
if (!is_string($content)) {
  respondConfiguration(400, ['error' => 'File contents must be text.']);
}
if ($fileKey === 'database') {
  $database = json_decode($content, true);
  if (json_last_error() !== JSON_ERROR_NONE || !is_array($database)) {
    respondConfiguration(400, ['error' => 'The database must contain valid JSON.']);
  }
}
if (file_put_contents($filePath, $content, LOCK_EX) === false) {
  respondConfiguration(500, ['error' => 'Unable to save file.']);
}

respondConfiguration(200, ['message' => 'File saved.']);
