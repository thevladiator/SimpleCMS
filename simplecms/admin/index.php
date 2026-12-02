<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Static Website, Website Generator">
    <link rel="stylesheet" type="text/css" href="../generator/admin/styles/admin.css">
    <link rel="icon" type="image/x-icon" href="../generator/admin/media/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="../generator/admin/media/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../generator/admin/media/favicon-32x32.png">
    <title>Static Blog Generator</title>
    <script>
      function generateSite() {
        document.getElementById('output').innerHTML = '';
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '../generator/generators/generateSite.php', true);
        xhr.onreadystatechange = function () {
          if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('output').innerHTML = xhr.responseText;
          }
        };
        xhr.send();
      }

      function publishArticle(slug) {
        document.getElementById('output').innerHTML = '';
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '../generator/generators/generateSingleArticle.php?slug=' + encodeURIComponent(slug), true);
        xhr.onreadystatechange = function () {
          if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('output').innerHTML = xhr.responseText;
          }
        };
        xhr.send();
      }

      document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.last-published[data-timestamp]').forEach(function (cell) {
          const timestamp = Number(cell.dataset.timestamp);
          if (Number.isFinite(timestamp)) {
            cell.textContent = new Date(timestamp * 1000).toLocaleString();
          }
        });
      });

      async function editArticle(slug, title) {
        const status = document.getElementById('editor-status');
        status.textContent = 'Loading article...';
        try {
          const response = await fetch('article-content.php?slug=' + encodeURIComponent(slug));
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'Unable to load article.');
          document.getElementById('editor-title').textContent = 'Editing: ' + title;
          document.getElementById('article-slug').value = slug;
          document.getElementById('article-html').value = result.content;
          status.textContent = '';
          document.getElementById('article-editor').hidden = false;
          document.getElementById('article-html').focus();
        } catch (error) {
          status.textContent = error.message;
        }
      }

      async function saveArticle() {
        const status = document.getElementById('editor-status');
        status.textContent = 'Saving...';
        try {
          const response = await fetch('article-content.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              slug: document.getElementById('article-slug').value,
              content: document.getElementById('article-html').value
            })
          });
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'Unable to save article.');
          status.textContent = 'Saved successfully.';
        } catch (error) {
          status.textContent = error.message;
        }
      }

      function doneEditingArticle() {
        document.getElementById('article-editor').hidden = true;
        document.getElementById('article-html').value = '';
        document.getElementById('article-slug').value = '';
        document.getElementById('editor-status').textContent = '';
      }

      async function editConfiguration(fileKey, fileName) {
        const status = document.getElementById('configuration-status');
        status.textContent = 'Loading file...';
        try {
          const response = await fetch('configuration-content.php?file=' + encodeURIComponent(fileKey));
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'Unable to load file.');
          document.getElementById('configuration-editor-title').textContent = 'Editing: ' + fileName;
          document.getElementById('configuration-file-key').value = fileKey;
          document.getElementById('configuration-content').value = result.content;
          status.textContent = '';
          document.getElementById('configuration-editor').hidden = false;
          document.getElementById('configuration-content').focus();
        } catch (error) {
          status.textContent = error.message;
        }
      }

      async function saveConfiguration() {
        const status = document.getElementById('configuration-status');
        status.textContent = 'Saving...';
        try {
          const response = await fetch('configuration-content.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              file: document.getElementById('configuration-file-key').value,
              content: document.getElementById('configuration-content').value
            })
          });
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'Unable to save file.');
          status.textContent = 'Saved successfully.';
        } catch (error) {
          status.textContent = error.message;
        }
      }

      function doneEditingConfiguration() {
        document.getElementById('configuration-editor').hidden = true;
        document.getElementById('configuration-content').value = '';
        document.getElementById('configuration-file-key').value = '';
        document.getElementById('configuration-status').textContent = '';
      }

      async function publishStyles() {
        const status = document.getElementById('styles-publish-status');
        status.textContent = 'Publishing...';
        try {
          const response = await fetch('publish-styles.php', { method: 'POST' });
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'Unable to publish stylesheet.');
          status.textContent = 'Published successfully.';
        } catch (error) {
          status.textContent = error.message;
        }
      }
    </script>
  </head>
  <body>
    <h1>Static Blog Generator</h1>
    <ol>
      <li><a href="javascript:void(0);" onclick="generateSite();">Generate Entire Static Blog</a></li>
    </ol>
    <h2>Configuration</h2>
    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th>Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>Database</td><td>simplecms-db.json</td><td><button type="button" onclick="editConfiguration('database', 'simplecms-db.json')">Edit</button> <button type="button" onclick="generateSite()">Re-Generate Site</button></td></tr>
        <tr><td>Site configuration</td><td>config.properties</td><td><button type="button" onclick="editConfiguration('properties', 'config.properties')">Edit</button> <button type="button" onclick="generateSite()">Re-Generate Site</button></td></tr>
        <tr><td>Styles</td><td>site.css</td><td><button type="button" onclick="editConfiguration('styles', 'site.css')">Edit</button> <button type="button" onclick="publishStyles()">Publish</button> <span id="styles-publish-status" role="status" aria-live="polite"></span></td></tr>
      </tbody>
    </table>
    <section id="configuration-editor" hidden>
      <h2 id="configuration-editor-title">Editing configuration</h2>
      <input type="hidden" id="configuration-file-key">
      <label for="configuration-content">File contents</label>
      <textarea id="configuration-content" spellcheck="false"></textarea>
      <button type="button" onclick="saveConfiguration()">Save</button>
      <button type="button" onclick="doneEditingConfiguration()">Done</button>
      <span id="configuration-status" role="status" aria-live="polite"></span>
    </section>
    <h2>Articles:</h2>
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Slug</th>
          <th>Last Published</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
<?php
require_once '../generator/ContentList.php';
require_once '../generator/config/Config.php';
$contentList = new ContentList();
$config = new Config();
$articles = $contentList->getArticles();
foreach($articles as $article) {
  $filePath = $config->SITE_ROOT . "/articles/{$article->slug}.html";
  $publishedAt = file_exists($filePath) ? filemtime($filePath) : null;
  $title = htmlspecialchars($article->title, ENT_QUOTES, 'UTF-8');
  $displaySlug = htmlspecialchars($article->slug, ENT_QUOTES, 'UTF-8');
  $articleUrl = htmlspecialchars(rtrim($config->SITE_URL_ROOT, '/') . '/articles/' . rawurlencode($article->slug) . '.html', ENT_QUOTES, 'UTF-8');
  $jsTitle = json_encode($article->title, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
  $jsSlug = json_encode($article->slug, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
  $publishedDisplay = $publishedAt === null ? 'Not published yet' : '';
  $timestampAttribute = $publishedAt === null ? '' : ' data-timestamp="' . (int)$publishedAt . '"';
  echo "<tr><td>{$title}</td><td><a href=\"{$articleUrl}\" target=\"_blank\" rel=\"noopener\">{$displaySlug}</a></td><td class=\"last-published\"{$timestampAttribute}>{$publishedDisplay}</td><td><button type=\"button\" onclick='editArticle({$jsSlug}, {$jsTitle})'>Edit</button> <button type=\"button\" onclick='publishArticle({$jsSlug})'>Publish</button></td></tr>";
}
?>
      </tbody>
    </table>
    <section id="article-editor" hidden>
      <h2 id="editor-title">Editing article</h2>
      <input type="hidden" id="article-slug">
      <label for="article-html">Article HTML</label>
      <textarea id="article-html" spellcheck="false"></textarea>
      <button type="button" onclick="saveArticle()">Save</button>
      <button type="button" onclick="doneEditingArticle()">Done</button>
      <span id="editor-status" role="status" aria-live="polite"></span>
    </section>
    <h2>Output:</h2>
    <div id="output"></div>
  </body>
</html>
