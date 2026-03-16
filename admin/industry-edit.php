<?php
declare(strict_types=1);
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/catalog_helpers.php';
require_roles(['admin','super_admin']);
$id=(int)($_GET['id'] ?? $_POST['id'] ?? 0); if($id<=0){http_response_code(400);exit('Invalid industry id.');}
[$message,$error]=catalog_handle_post('industry',['update_item']);
$categories=catalog_get_categories('industry');
$stmt=db()->prepare('SELECT id,name,slug,category_id,short_description,content_html,image_url,cta_url,sort_order,is_active FROM industries WHERE id=:id LIMIT 1');
$stmt->execute(['id'=>$id]);$item=$stmt->fetch(); if(!$item){http_response_code(404);exit('Industry not found.');}
ob_start(); ?>
<h2 class="h4 mb-3">Edit Industry</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="row g-2 border rounded p-3"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e((string)$item['name']) ?>" required></div><div class="col-md-3"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e((string)$item['slug']) ?>"></div><div class="col-md-2"><label class="form-label">Category</label><select class="form-select" name="category_id" required><option value="">Select</option><?php foreach($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)$item['category_id']===(int)$cat['id']?'selected':'' ?>><?= e((string)$cat['name']) ?></option><?php endforeach; ?></select></div><div class="col-md-1"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div><div class="col-md-2 d-flex align-items-end"><label><input type="checkbox" name="is_active" <?= (int)$item['is_active']===1?'checked':'' ?>> Active</label></div><div class="col-md-6"><label class="form-label">Image URL</label><input class="form-control" name="image_url" value="<?= e((string)$item['image_url']) ?>"></div><div class="col-md-6"><label class="form-label">CTA URL</label><input class="form-control" name="cta_url" value="<?= e((string)$item['cta_url']) ?>"></div><div class="col-md-12"><label class="form-label">Short Description</label><textarea class="form-control" rows="3" name="short_description"><?= e((string)$item['short_description']) ?></textarea></div><div class="col-md-12"><label class="form-label">Content (HTML)</label><textarea class="form-control" rows="8" name="content_html"><?= e((string)$item['content_html']) ?></textarea></div><div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit" name="action" value="update_item">Save</button><a class="btn btn-outline-secondary" href="industries-list.php">Back</a></div></form>
<?php admin_render('Edit Industry','industries_list',(string)ob_get_clean());
