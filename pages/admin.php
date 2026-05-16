<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = 'Панель администратора';

$stmt = $pdo->query('
    SELECT o.*, u.login, u.full_name, u.phone, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
');
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = ['new' => 'Новая', 'in_progress' => 'В обработке', 'completed' => 'Готово'];
$statusClass  = ['new' => 'primary', 'in_progress' => 'warning',   'completed' => 'success'];

include '../includes/header.php';
?>

<div class="container py-4">
  <h5 class="fw-bold mb-4">⚙️ Панель администратора</h5>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success py-2">✓ Статус заявки обновлён!</div>
  <?php endif; ?>

  <div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-dark text-white fw-semibold">
      Все заявки <span class="badge bg-secondary"><?= count($orders) ?></span>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>№</th>
            <th>Пользователь</th>
            <th>Контакты</th>
            <th>Услуга</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Изменить</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($orders) > 0): ?>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td class="text-muted"><?= $o['id'] ?></td>
                <td>
                  <div class="fw-semibold"><?= htmlspecialchars($o['full_name']) ?></div>
                  <div class="text-muted small">@<?= htmlspecialchars($o['login']) ?></div>
                </td>
                <td>
                  <div class="small"><?= htmlspecialchars($o['phone']) ?></div>
                  <div class="text-muted small"><?= htmlspecialchars($o['email']) ?></div>
                </td>
                <td><?= htmlspecialchars($o['service_name']) ?></td>
                <td><?= date('d.m.Y', strtotime($o['service_date'])) ?></td>
                <td><?= $o['pay_method'] === 'online' ? '💳 Онлайн' : '🏧 Терминал' ?></td>
                <td><span class="badge bg-<?= $statusClass[$o['status']] ?>"><?= $statusLabels[$o['status']] ?></span></td>
                <td>
                  <form method="POST" action="../handlers/admin_handler.php" class="d-flex gap-1">
                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                    <select name="status" class="form-select form-select-sm" style="width:130px;">
                      <option value="new"         <?= $o['status']==='new'         ?'selected':'' ?>>Новая</option>
                      <option value="in_progress" <?= $o['status']==='in_progress' ?'selected':'' ?>>В обработке</option>
                      <option value="completed"   <?= $o['status']==='completed'   ?'selected':'' ?>>Готово</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">✓</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Заявок пока нет</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
