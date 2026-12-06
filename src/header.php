<?php $me = $_SESSION['user'] ?? null; ?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tablica</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">● Tablica</a>
  <nav>
  <?php if ($me): ?>
    <span class="me">@<?= htmlspecialchars($me) ?></span>
    <a href="logout.php">Wyloguj</a>
  <?php else: ?>
    <a href="login.php">Zaloguj</a>
    <a class="btn" href="register.php">Załóż konto</a>
  <?php endif; ?>
  </nav>
</header>
<div id="greet" class="greet" hidden></div>
