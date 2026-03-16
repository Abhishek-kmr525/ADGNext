<?php
declare(strict_types=1);
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/catalog_helpers.php';
require_roles(['admin','super_admin']);
[$message,$error]=catalog_handle_post('industry',['create_item']);
$categories=array_values(array_filter(catalog_get_categories('industry'), static fn($c)=>(int)$c['is_active']===1));
ob_start(); ?>
<h2 class="h4 mb-3">Add New Industry</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="row g-2 border rounded p-3"><input type="hidden" name="action" value="create_item"><div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" required></div><div class="col-md-3"><label class="form-label">Slug</label><input class="form-control" name="slug"></div><div class="col-md-2"><label class="form-label">Category</label><select class="form-select" name="category_id" required><option value="">Select</option><?php foreach($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>"><?= e((string)$cat['name']) ?></option><?php endforeach; ?></select></div><div class="col-md-1"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="0"></div><div class="col-md-2 d-flex align-items-end"><label><input type="checkbox" name="is_active" checked> Active</label></div><div class="col-md-6"><label class="form-label">Image URL</label><input class="form-control" name="image_url"></div><div class="col-md-6"><label class="form-label">CTA URL</label><input class="form-control" name="cta_url" value="contact.html"></div><div class="col-md-12"><label class="form-label">Short Description</label><textarea class="form-control" rows="3" name="short_description"></textarea></div><div class="col-md-12"><label class="form-label">Content (HTML)</label><textarea class="form-control" rows="8" name="content_html"></textarea></div><div class="col-12"><button class="btn btn-success" type="submit">Create Industry</button></div></form>
<?php admin_render('Add Industry','industries_add',(string)ob_get_clean());
