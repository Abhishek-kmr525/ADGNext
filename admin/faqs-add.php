<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/faq_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = faq_handle_post(['create_faq']);

ob_start();
?>
<h2 class="h4 mb-3">Add New FAQ</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="create_faq">
  <div class="col-md-9"><label class="form-label">Question</label><input class="form-control" name="question" required></div>
  <div class="col-md-3"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
  <div class="col-md-12"><label class="form-label">Answer</label><textarea class="form-control" rows="6" name="answer" required></textarea></div>
  <div class="col-md-3 d-flex align-items-end"><label><input type="checkbox" name="is_active" checked> Active</label></div>
  <div class="col-12"><button class="btn btn-success" type="submit">Create FAQ</button></div>
</form>
<?php
admin_render('Add FAQ', 'faqs_add', (string) ob_get_clean());
