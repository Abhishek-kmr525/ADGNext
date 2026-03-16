<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/home_stats_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = home_stats_handle_post(['update_stat']);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT id, label, stat_value, suffix, sort_order, is_active FROM homepage_stats WHERE id=:id LIMIT 1');
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();
if (!$item) {
    header('Location: home-stats-list.php');
    exit;
}

ob_start();
?>
<h2 class="h4 mb-3">Edit Homepage Stat</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="update_stat">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <div class="col-md-6"><label class="form-label">Label</label><input class="form-control" name="label" value="<?= e((string)$item['label']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">Value</label><input class="form-control" name="stat_value" value="<?= e((string)$item['stat_value']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">Suffix</label><input class="form-control" name="suffix" value="<?= e((string)$item['suffix']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div>
  <div class="col-md-3 d-flex align-items-end"><label><input type="checkbox" name="is_active" <?= (int)$item['is_active'] === 1 ? 'checked' : '' ?>> Active</label></div>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit">Save</button><a class="btn btn-outline-secondary" href="home-stats-list.php">Back</a></div>
</form>
<?php
admin_render('Edit Homepage Stat', 'home_stats_list', (string) ob_get_clean());
