<?php
require_once __DIR__ . '/../../includes/functions.php';
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Admin') ?> | Paneli</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="sidebar">
        <a class="admin-brand" href="dashboard.php">RESTAURANT<span>ADMIN</span></a>
        <nav>
            <a href="dashboard.php">◫ &nbsp; Dashboard</a>
            <a href="menu-items.php">☷ &nbsp; Artikujt</a>
            <a href="categories.php">▦ &nbsp; Kategoritë</a>
            <a href="../index.php" target="_blank">↗ &nbsp; Shiko menunë</a>
        </nav>
        <form method="post" action="logout.php" class="logout-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="logout-button" type="submit">Dil nga llogaria</button>
        </form>
    </aside>
    <main class="admin-main">
        <header class="topbar"><span>Paneli i administratorit</span><span class="admin-pill">Administrator</span></header>
        <div class="admin-content">
            <?php show_flash(); ?>