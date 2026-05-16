<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

$pageTitle = 'Запись на услугу';
$services  = ['Замена паспорта', 'Справка о несудимости', 'Выписка из ЕГРН'];

include '../includes/header.php';
?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">📋 Запись на услугу</h5>

          <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($_GET['error']) ?></div>
          <?php endif; ?>

          <form method="POST" action="../handlers/order_handler.php">

            <div class="mb-3">
              <label class="form-label fw-semibold small text-uppercase text-muted">Услуга</label>
              <select name="service_name" class="form-select" required>
                <option value="">— Выберите услугу —</option>
                <?php foreach ($services as $s): ?>
                  <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold small text-uppercase text-muted">Дата оказания услуги</label>
              <input type="date" name="service_date" class="form-control"
                     min="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold small text-uppercase text-muted">Способ оплаты</label>
              <div class="d-flex gap-4 mt-1">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="pay_method" id="online" value="online" checked>
                  <label class="form-check-label" for="online">💳 Онлайн</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="pay_method" id="terminal" value="terminal">
                  <label class="form-check-label" for="terminal">🏧 В терминале</label>
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Отправить заявку</button>
          </form>

          <p class="text-center mt-3 text-muted small">
            <a href="dashboard.php" class="text-primary">← Вернуться к заявкам</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
