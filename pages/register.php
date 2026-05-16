<?php
session_start();
$pageTitle = 'Регистрация';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
include '../includes/header.php';
?>

<main class="d-flex align-items-center justify-content-center" style="min-height:calc(100vh - 60px); background:#f0f2f5;">
  <div class="card shadow-sm" style="width:100%;max-width:460px;border-radius:12px;border:none;">
    <div class="card-body p-4">
      <h4 class="fw-bold mb-1 text-center">Регистрация</h4>
      <p class="text-muted text-center small mb-4">Создайте аккаунт для записи на услуги</p>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php endif; ?>

      <form method="POST" action="../handlers/register_handler.php" id="registerForm">

        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">ФИО (кириллица)</label>
          <input type="text" name="full_name" id="full_name" class="form-control"
                 placeholder="Иванов Иван Иванович" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">Логин (латиница + цифры, мин. 6)</label>
          <input type="text" name="login" id="login" class="form-control"
                 placeholder="mylogin123" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">Пароль (мин. 8 символов)</label>
          <div class="input-group">
            <input type="password" name="password" id="password" class="form-control"
                   placeholder="Минимум 8 символов" required>
            <button type="button" class="btn btn-outline-secondary" onclick="togglePass()">Показать</button>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">Телефон</label>
          <input type="tel" name="phone" id="phone" class="form-control"
                 placeholder="+7(XXX)XXX-XX-XX" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small text-uppercase text-muted">Email</label>
          <input type="email" name="email" id="email" class="form-control"
                 placeholder="example@mail.ru" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Зарегистрировать</button>
      </form>

      <p class="text-center mt-3 text-muted small">
        Уже есть аккаунт? <a href="login.php" class="text-primary fw-semibold">Войти</a>
      </p>
    </div>
  </div>
</main>

<?php include '../includes/footer.php'; ?>
