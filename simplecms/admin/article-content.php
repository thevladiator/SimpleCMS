<?php

require_once dirname(__DIR__) . '/generator/ContentList.php';
require_once dirname(__DIR__) . '/generator/config/Config.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): void {
  http_response_code($status);
  echo json_encode($body);
  exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$payload = [];
if ($method === 'POST') {
  $payload = json_decode(file_get_contents('php://input'), true);
  if (!is_array($payload)) {
    respond(400, ['error' => 'Invalid request body.']);
  }
} elseif ($method !== 'GET') {
  header('Allow: GET, POST');
  respond(405, ['error' => 'Method not allowed.']);
}

$slug = $method === 'POST' ? ($payload['slug'] ?? null) : ($_GET['slug'] ?? null);
if (!is_string($slug) || $slug === '') {
  respond(400, ['error' => 'A valid article slug is required.']);
}

// Only slugs present in the content index are allowed to address article files.
$contentList = new ContentList();
if (!$contentList->getArticleBySlug($slug)) {
  respond(404, ['error' => 'Article not found.']);
}

$config = new Config();
$articlePath = $config->CONTENT_ROOT . '/articles/' . $slug . '.html';

if ($method === 'GET') {
  if (!file_exists($articlePath)) {
    respond(200, ['content' => '']);
  }
  if (!is_file($articlePath) || !is_readable($articlePath)) {
    respond(404, ['error' => 'Article content file not found.']);
  }
  $content = file_get_contents($articlePath);
  if ($content === false) {
    respond(500, ['error' => 'Unable to read article content.']);
  }
  respond(200, ['content' => $content]);
}

$content = $payload['content'] ?? null;
if (!is_string($content)) {
  respond(400, ['error' => 'Article content must be text.']);
}
$articleDirectory = dirname($articlePath);
if (!is_dir($articleDirectory) && !mkdir($articleDirectory, 0775, true) && !is_dir($articleDirectory)) {
  respond(500, ['error' => 'Unable to create the articles directory.']);
}
if (file_put_contents($articlePath, $content, LOCK_EX) === false) {
  respond(500, ['error' => 'Unable to save article content.']);
}

respond(200, ['message' => 'Article saved.']);
