<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/testimonial_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = testimonial_handle_post(['update_testimonial']);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT id, person_name, role_title, company_name, quote_text, rating, image_url, sort_order, is_active FROM testimonials WHERE id=:id LIMIT 1');
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();
if (!$item) {
    header('Location: testimonials-list.php');
    exit;
}

ob_start();
?>
<h2 class="h4 mb-3">Edit Testimonial</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="update_testimonial">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <div class="col-md-4"><label class="form-label">Person Name</label><input class="form-control" name="person_name" value="<?= e((string)$item['person_name']) ?>" required></div>
  <div class="col-md-4"><label class="form-label">Role Title</label><input class="form-control" name="role_title" value="<?= e((string)$item['role_title']) ?>" required></div>
  <div class="col-md-4"><label class="form-label">Company Name</label><input class="form-control" name="company_name" value="<?= e((string)$item['company_name']) ?>"></div>
  <div class="col-md-2"><label class="form-label">Rating</label><input class="form-control" type="number" min="1" max="5" name="rating" value="<?= (int)$item['rating'] ?>"></div>
  <div class="col-md-2"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div>
  <div class="col-md-4"><label class="form-label">Image Upload</label><input class="form-control" type="file" name="image_file" accept="image/*"></div>
  <div class="col-md-4"><label class="form-label">Image URL</label><input class="form-control" name="image_url" value="<?= e((string)$item['image_url']) ?>"></div>
  <div class="col-md-12"><label class="form-label">Quote</label><textarea class="form-control" rows="5" name="quote_text" required><?= e((string)$item['quote_text']) ?></textarea></div>
  <div class="col-md-3 d-flex align-items-end"><label><input type="checkbox" name="is_active" <?= (int)$item['is_active'] === 1 ? 'checked' : '' ?>> Active</label></div>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit">Save</button><a class="btn btn-outline-secondary" href="testimonials-list.php">Back</a></div>
</form>
<?php
admin_render('Edit Testimonial', 'testimonials_list', (string) ob_get_clean());
