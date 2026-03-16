<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/testimonial_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = testimonial_handle_post(['create_testimonial']);

ob_start();
?>
<h2 class="h4 mb-3">Add New Testimonial</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="create_testimonial">
  <div class="col-md-4"><label class="form-label">Person Name</label><input class="form-control" name="person_name" required></div>
  <div class="col-md-4"><label class="form-label">Role Title</label><input class="form-control" name="role_title" required></div>
  <div class="col-md-4"><label class="form-label">Company Name</label><input class="form-control" name="company_name"></div>
  <div class="col-md-2"><label class="form-label">Rating</label><input class="form-control" type="number" min="1" max="5" name="rating" value="5"></div>
  <div class="col-md-2"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
  <div class="col-md-4"><label class="form-label">Image Upload</label><input class="form-control" type="file" name="image_file" accept="image/*"></div>
  <div class="col-md-4"><label class="form-label">Image URL</label><input class="form-control" name="image_url"></div>
  <div class="col-md-12"><label class="form-label">Quote</label><textarea class="form-control" rows="5" name="quote_text" required></textarea></div>
  <div class="col-md-3 d-flex align-items-end"><label><input type="checkbox" name="is_active" checked> Active</label></div>
  <div class="col-12"><button class="btn btn-success" type="submit">Create Testimonial</button></div>
</form>
<?php
admin_render('Add Testimonial', 'testimonials_add', (string) ob_get_clean());
