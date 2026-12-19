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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="Description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

  <link rel="icon" href="./images/logo_redeecia_mini.png" type="image/x-icon">
  <link rel="shortcut icon" href="./images/logo_redeecia_mini.png" type="image/x-icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <link rel="stylesheet" href="./css/style.css?v=<?= $__css_ver ?>">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

</head>
<body>
