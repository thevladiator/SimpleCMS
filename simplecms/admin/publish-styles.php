<?php

require_once dirname(__DIR__) . '/generator/config/Config.php';

header('Content-Type: application/json; charset=utf-8');

function respondStylePublish(int $status, array $body): void {
  http_response_code($status);
  echo json_encode($body);
  exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  header('Allow: POST');
  respondStylePublish(405, ['error' => 'Method not allowed.']);
}

$config = new Config();
$source = $config->CONTENT_ROOT . '/styles/site.css';
$destinationDirectory = rtrim($config->SITE_ROOT, '/\\') . '/styles';
$destination = $destinationDirectory . '/site.css';

if (!is_file($source) || !is_readable($source)) {
  respondStylePublish(404, ['error' => 'Source stylesheet does not exist or cannot be read.']);
}
if (!is_dir($destinationDirectory) && !mkdir($destinationDirectory, 0775, true) && !is_dir($destinationDirectory)) {
  respondStylePublish(500, ['error' => 'Unable to create the published styles directory.']);
}
if (!copy($source, $destination)) {
  respondStylePublish(500, ['error' => 'Unable to publish the stylesheet.']);
}

respondStylePublish(200, ['message' => 'Stylesheet published.']);
