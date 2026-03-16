<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/faq_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = faq_handle_post(['delete_faq', 'update_settings']);
$settings = faq_get_settings();
$items = faq_get_items();

ob_start();
?>
<h2 class="h4 mb-3">All FAQs</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Section Content</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="update_settings">
    <div class="col-md-4"><label class="form-label">Subtitle</label><input class="form-control" name="section_subtitle" value="<?= e((string)$settings['section_subtitle']) ?>"></div>
    <div class="col-md-8"><label class="form-label">Section Title</label><input class="form-control" name="section_title" value="<?= e((string)$settings['section_title']) ?>" required></div>
    <div class="col-md-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="section_description"><?= e((string)$settings['section_description']) ?></textarea></div>
    <div class="col-md-4"><label class="form-label">Button Label</label><input class="form-control" name="button_label" value="<?= e((string)$settings['button_label']) ?>"></div>
    <div class="col-md-8"><label class="form-label">Button Link</label><input class="form-control" name="button_href" value="<?= e((string)$settings['button_href']) ?>"></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Save</button></div>
  </form>
</div>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light"><tr><th>ID</th><th>Question</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$items): ?><tr><td colspan="5" class="text-center text-muted py-4">No FAQs found.</td></tr><?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int)$item['id'] ?></td>
          <td><?= e((string)$item['question']) ?></td>
          <td><?= (int)$item['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          <td><?= (int)$item['sort_order'] ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="faqs-edit.php?id=<?= (int)$item['id'] ?>">Edit</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_faq" onclick="return confirm('Delete this FAQ?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('All FAQs', 'faqs_list', (string) ob_get_clean());
