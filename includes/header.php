<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Городской центр услуг') ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<nav class="navbar navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../pages/dashboard.php">🏛️ Городской центр услуг</a>
        <div class="d-flex align-items-center gap-2">
            <span class="text-white-50 small me-2">👤 <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></span>
            <a href="../pages/dashboard.php" class="btn btn-outline-light btn-sm">Мои заявки</a>
            <a href="../pages/new_order.php" class="btn btn-light btn-sm">+ Заявка</a>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="../pages/admin.php" class="btn btn-warning btn-sm">⚙️ Админ</a>
            <?php endif; ?>
            <a href="../pages/logout.php" class="btn btn-outline-danger btn-sm">Выйти</a>
        </div>
    </div>
</nav>
<?php else: ?>
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🏛️ Городской центр услуг</a>
        <div class="d-flex gap-2">
            <a href="../pages/login.php" class="btn btn-outline-light btn-sm">Войти</a>
            <a href="../pages/register.php" class="btn btn-light btn-sm">Регистрация</a>
        </div>
    </div>
</nav>
<?php endif; ?>
