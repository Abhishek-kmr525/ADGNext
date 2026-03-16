<?php
declare(strict_types=1);
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/catalog_helpers.php';
require_roles(['admin','super_admin']);
[$message,$error]=catalog_handle_post('industry',['delete_item']);
$items=catalog_get_items('industry');
ob_start(); ?>
<h2 class="h4 mb-3">All Industries</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="table-responsive border rounded"><table class="table table-striped align-middle mb-0"><thead class="table-light"><tr><th>ID</th><th>Name</th><th>Category</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead><tbody><?php if(!$items): ?><tr><td colspan="6" class="text-center text-muted py-4">No industries found.</td></tr><?php endif; ?><?php foreach($items as $item): ?><tr><td><?= (int)$item['id'] ?></td><td><strong><?= e((string)$item['name']) ?></strong><br><small class="text-muted"><?= e((string)$item['slug']) ?></small></td><td><?= e((string)($item['category_name']??'-')) ?></td><td><?= (int)$item['is_active']===1?'Active':'Inactive' ?></td><td><?= (int)$item['sort_order'] ?></td><td><a class="btn btn-sm btn-primary" href="industry-edit.php?id=<?= (int)$item['id'] ?>">Edit</a><form method="post" class="d-inline"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_item" onclick="return confirm('Delete this industry?');">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
<?php admin_render('All Industries','industries_list',(string)ob_get_clean());
