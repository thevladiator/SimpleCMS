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

      function generateArticle(slug) {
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
    </script>
  </head>
  <body>
    <h1>Static Blog Generator</h1>
    <ol>
      <li><a href="javascript:void(0);" onclick="generateSite();">Generate Entire Static Blog</a></li>
    </ol>
    <h2>Articles:</h2>
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Last Generated</th>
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
  $lastGenerated = file_exists($filePath) ? date('Y-m-d H:i:s', filemtime($filePath)) : 'Not generated yet';
  $title = htmlspecialchars($article->title, ENT_QUOTES, 'UTF-8');
  $jsTitle = json_encode($article->title, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
  $jsSlug = json_encode($article->slug, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
  $generated = htmlspecialchars($lastGenerated, ENT_QUOTES, 'UTF-8');
  echo "<tr><td>{$title}</td><td>{$generated}</td><td><button type=\"button\" onclick='editArticle({$jsSlug}, {$jsTitle})'>Edit</button> <button type=\"button\" onclick='generateArticle({$jsSlug})'>Generate</button></td></tr>";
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
      <span id="editor-status" role="status" aria-live="polite"></span>
    </section>
    <h2>Output:</h2>
    <div id="output"></div>
  </body>
</html>
