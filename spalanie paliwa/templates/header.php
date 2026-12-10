<?php if (!defined("APP_NAME")) { header("Location: ../kontroler.php"); exit; }  ?>
<?php

$page_title = $page_title ?? "";
$zalogowany = !empty($_SESSION["zalogowany"]);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title !== "" ? $page_title . " – " . APP_NAME : APP_NAME) ?></title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <div class="header-inner">
    <div class="brand">
      <?= htmlspecialchars(APP_NAME) ?>
      <?php if ($page_title !== ""): ?><small><?= htmlspecialchars($page_title) ?></small><?php endif; ?>
    </div>
    <?php if ($zalogowany): ?>
    <nav class="user-nav">
      <span><?= htmlspecialchars($_SESSION["imie"]) ?></span>
      <span class="badge"><?= htmlspecialchars($_SESSION["rola"]) ?></span>
      <a href="wyloguj.php">Wyloguj</a>
    </nav>
    <?php endif; ?>
  </div>
</header>
<main class="container">
