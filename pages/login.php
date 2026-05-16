<?php
session_start();
$pageTitle = 'Вход';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
include '../includes/header.php';
?>

<main class="d-flex align-items-center justify-content-center" style="min-height:calc(100vh - 60px); background:#f0f2f5;">
  <div class="card shadow-sm" style="width:100%;max-width:420px;border-radius:12px;border:none;">
    <div class="card-body p-4">
      <h4 class="fw-bold mb-1 text-center">Вход в систему</h4>
      <p class="text-muted text-center small mb-4">Введите логин и пароль</p>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success py-2">Регистрация успешна! Войдите в систему.</div>
      <?php endif; ?>

      <form method="POST" action="../handlers/login_handler.php" id="loginForm">
        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">Логин</label>
          <input type="text" name="login" id="login" class="form-control" placeholder="Ваш логин" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">Пароль</label>
          <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" placeholder="Ваш пароль" required>
            <button type="button" class="btn btn-outline-secondary" onclick="togglePass()">Показать</button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Войти</button>
      </form>

      <p class="text-center mt-3 text-muted small">
        Нет аккаунта? <a href="register.php" class="text-primary fw-semibold">Зарегистрироваться</a>
      </p>
    </div>
  </div>
</main>

<?php include '../includes/footer.php'; ?>
