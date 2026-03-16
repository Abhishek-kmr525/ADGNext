<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/testimonial_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = testimonial_handle_post(['delete_testimonial', 'update_settings']);
$settings = testimonial_get_settings();
$items = testimonial_get_items();

ob_start();
?>
<h2 class="h4 mb-3">All Testimonials</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Section Content</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="update_settings">
    <div class="col-md-4"><label class="form-label">Subtitle</label><input class="form-control" name="section_subtitle" value="<?= e((string)$settings['section_subtitle']) ?>"></div>
    <div class="col-md-8"><label class="form-label">Section Title</label><input class="form-control" name="section_title" value="<?= e((string)$settings['section_title']) ?>" required></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Save</button></div>
  </form>
</div>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light"><tr><th>ID</th><th>Image</th><th>Name</th><th>Role</th><th>Company</th><th>Rating</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$items): ?><tr><td colspan="9" class="text-center text-muted py-4">No testimonials found.</td></tr><?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int)$item['id'] ?></td>
          <td><?php if ((string)$item['image_url'] !== ''): ?><img src="../<?= e((string)$item['image_url']) ?>" alt="<?= e((string)$item['person_name']) ?>" style="width:56px;height:56px;object-fit:cover;border-radius:10px;"><?php endif; ?></td>
          <td><?= e((string)$item['person_name']) ?></td>
          <td><?= e((string)$item['role_title']) ?></td>
          <td><?= e((string)$item['company_name']) ?></td>
          <td><?= (int)$item['rating'] ?>/5</td>
          <td><?= (int)$item['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          <td><?= (int)$item['sort_order'] ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="testimonials-edit.php?id=<?= (int)$item['id'] ?>">Edit</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_testimonial" onclick="return confirm('Delete this testimonial?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('All Testimonials', 'testimonials_list', (string) ob_get_clean());
