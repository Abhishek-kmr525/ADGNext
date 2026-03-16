<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/home_stats_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = home_stats_handle_post(['delete_stat', 'update_settings']);
$settings = home_stats_get_settings();
$items = home_stats_get_items();

ob_start();
?>
<h2 class="h4 mb-3">Homepage Stats</h2>
<p class="text-muted">Manage the number counters shown in the “Why Businesses Choose ADGNext” section on the homepage.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Section Content</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="update_settings">
    <div class="col-md-10">
      <label class="form-label">Section Title</label>
      <input class="form-control" name="section_title" value="<?= e((string)$settings['section_title']) ?>" required>
    </div>
    <div class="col-md-2 d-flex align-items-end">
      <button class="btn btn-primary w-100" type="submit">Save</button>
    </div>
  </form>
</div>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light"><tr><th>ID</th><th>Label</th><th>Value</th><th>Suffix</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$items): ?><tr><td colspan="7" class="text-center text-muted py-4">No stats found.</td></tr><?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int)$item['id'] ?></td>
          <td><?= e((string)$item['label']) ?></td>
          <td><?= e((string)$item['stat_value']) ?></td>
          <td><?= e((string)$item['suffix']) ?></td>
          <td><?= (int)$item['sort_order'] ?></td>
          <td><?= (int)$item['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="home-stats-edit.php?id=<?= (int)$item['id'] ?>">Edit</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_stat" onclick="return confirm('Delete this stat?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('Homepage Stats', 'home_stats_list', (string) ob_get_clean());
