<?php
// inc/header.php
if (!isset($page_title) || $page_title === '') {
  $page_title = 'Rede&Cia';
}
if (!isset($page_description) || $page_description === '') {
  $page_description = 'BacuriDigital - Rede&Cia';
}
$__css_fs = dirname(__DIR__) . '/css/style.css';
$__css_ver = file_exists($__css_fs) ? filemtime($__css_fs) : time();
$__js_gagarin_fs = dirname(__DIR__) . '/js/gagarin.js';
$__js_gagarin_ver = file_exists($__js_gagarin_fs) ? filemtime($__js_gagarin_fs) : time();

// Prefix de assets para funcionar em subpastas (ex: /admin)
$__script_dir = trim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$__depth = ($__script_dir === '' || $__script_dir === '.') ? 0 : (substr_count($__script_dir, '/') + 1);
$__asset_prefix = ($__depth === 0) ? '.' : str_repeat('..', $__depth);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="Description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

  <link rel="icon" href="<?= $__asset_prefix ?>/images/logo_redeecia.png" type="image/x-icon">
  <link rel="shortcut icon" href="<?= $__asset_prefix ?>/images/logo_redeecia.png" type="image/x-icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <link rel="stylesheet" href="<?= $__asset_prefix ?>/css/style.css?v=<?= $__css_ver ?>">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

  <!-- JS (jQuery + scripts do sistema) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    // Fallback local se o CDN falhar
    if (!window.jQuery) {
      document.write('<script src="<?= $__asset_prefix ?>/js/jquery.min.js"><\/script>');
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="<?= $__asset_prefix ?>/js/gagarin.js?v=<?= $__js_gagarin_ver ?>" defer></script>

</head>
<body>
