<?php
$current = basename($_SERVER['PHP_SELF']);
$title = $page_title ?? 'Wescura Health';
$description = $page_description ?? 'Wescura Health website';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  
  <!-- Favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="shortcut icon" href="/favicon.ico">

</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="/">
  <img src="/assets/img/wescura_logo.png" alt="Wescura Health">
  <span class="brand-text">Wescura Health</span>
</a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav class="nav-links">
      <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="/">Home</a>
      <a class="<?= $current === 'pharma.php' ? 'active' : '' ?>" href="/pharma">Pharma</a>
      <a href="pharma.php#programs">Programs</a>
      <a href="#contact">Contact</a>
    </nav>
  </div>
</header>
<main>
