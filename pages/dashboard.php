<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

$pageTitle = 'Мои заявки';
$user = getCurrentUser($pdo);
if (!$user) { header('Location: login.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = ['new' => 'Новая', 'in_progress' => 'В обработке', 'completed' => 'Готово'];
$statusClass  = ['new' => 'primary', 'in_progress' => 'warning', 'completed' => 'success'];

include '../includes/header.php';
?>

<div class="container py-4">

  <!-- Карточка пользователя -->
  <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <h5 class="fw-bold mb-1">👤 <?= htmlspecialchars($user['full_name']) ?></h5>
        <div class="text-muted small">
          📧 <?= htmlspecialchars($user['email']) ?> &nbsp;|&nbsp;
          📞 <?= htmlspecialchars($user['phone']) ?>
        </div>
      </div>
      <a href="new_order.php" class="btn btn-primary">+ Новая заявка</a>
    </div>
  </div>

  <?php if (isset($_GET['order_created'])): ?>
    <div class="alert alert-success">✓ Заявка успешно создана!</div>
  <?php endif; ?>

  <h5 class="fw-bold mb-3">Мои заявки <span class="badge bg-secondary"><?= count($orders) ?></span></h5>

  <?php if (count($orders) > 0): ?>
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-dark">
            <tr>
              <th>№</th>
              <th>Услуга</th>
              <th>Дата</th>
              <th>Оплата</th>
              <th>Статус</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td class="text-muted"><?= $o['id'] ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($o['service_name']) ?></td>
                <td><?= date('d.m.Y', strtotime($o['service_date'])) ?></td>
                <td><?= $o['pay_method'] === 'online' ? '💳 Онлайн' : '🏧 В терминале' ?></td>
                <td><span class="badge bg-<?= $statusClass[$o['status']] ?>"><?= $statusLabels[$o['status']] ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <div class="text-center py-5 text-muted">
      <div style="font-size:48px;">📋</div>
      <p class="mt-2">У вас пока нет заявок</p>
      <a href="new_order.php" class="btn btn-primary">Подать первую заявку</a>
    </div>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
