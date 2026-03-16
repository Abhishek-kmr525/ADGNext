<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/menu_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = menu_handle_post(['delete']);
$rows = menu_get_items();

ob_start();
?>
<h2 class="h4 mb-3">All Menu Items</h2>
<p class="text-muted">List view for header and footer menu links.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light">
      <tr><th>ID</th><th>Label</th><th>URL</th><th>Location</th><th>Section</th><th>Order</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-muted py-4">No menu items found.</td></tr><?php endif; ?>
      <?php foreach ($rows as $item): ?>
        <tr>
          <td><?= (int)$item['id'] ?></td>
          <td><?= e((string)$item['label']) ?></td>
          <td><code><?= e((string)$item['href']) ?></code></td>
          <td><?= e((string)$item['location']) ?></td>
          <td><?= e((string)($item['section_key'] ?? '-')) ?></td>
          <td><?= (int)$item['menu_order'] ?></td>
          <td><?= (int)$item['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="menu-edit.php?id=<?= (int)$item['id'] ?>">Edit</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit" name="action" value="delete" onclick="return confirm('Delete this menu item?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('All Menu Items', 'menu_list', (string)ob_get_clean());
