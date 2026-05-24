<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page = $page ?? 'dashboard';
$user = current_user();
$nav = [
    'dashboard' => ['Dashboard', '📊'],
    'clients'   => ['Clients', '👥'],
    'projects'  => ['Projects', '📁'],
    'employees' => ['Employees', '👤'],
    'materials' => ['Materials', '📦'],
    'expenses'  => ['Expenses', '💸'],
    'invoices'  => ['Invoices', '📄'],
    'reports'   => ['Reports', '📈'],
    'settings'  => ['Settings', '⚙️'],
];
$f = flash();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h(ucfirst($page)) ?> - <?= APP_NAME ?></title>
<link rel="stylesheet" href="/ims/assets/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-logo">IMS</div>
      <div>
        <div class="brand-title">Interior Mgmt</div>
        <div class="brand-sub">Management System</div>
      </div>
    </div>
    <div class="nav-label">NAVIGATION</div>
    <nav class="nav">
      <?php foreach ($nav as $key => [$label, $icon]):
        if ($key === 'settings' && !is_admin()) continue;
      ?>
        <a href="/ims/index.php?page=<?= $key ?>" class="nav-item <?= $page === $key ? 'active' : '' ?>">
          <span class="nav-icon"><?= $icon ?></span><?= $label ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="user-box">
      <div class="avatar"><?= strtoupper(substr($user['full_name'],0,2)) ?></div>
      <div class="user-info">
        <div class="user-name"><?= h($user['username']) ?></div>
        <div class="user-role"><?= h(ucfirst($user['role'])) ?></div>
      </div>
      <a href="/ims/logout.php" class="logout" title="Logout">⎋</a>
    </div>
  </aside>

  <main class="main">
    <header class="topbar">
      <h2><span class="dot"></span> <?= h(ucfirst($page)) ?></h2>
      <div class="topbar-right">
        <div class="avatar small"><?= strtoupper(substr($user['full_name'],0,2)) ?></div>
        <span><?= h($user['username']) ?></span>
      </div>
    </header>

    <?php if ($f): ?>
      <div class="alert <?= h($f['type']) ?>"><?= h($f['msg']) ?></div>
    <?php endif; ?>

    <div class="content">
