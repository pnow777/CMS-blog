<?php
$category = $params['category'] ?? [];
?>
<?php if ($category) : ?>
<div class="form-wrapper">
  <form method="POST" action="./?controller=adminCategory&action=edit" class="form-card">
    <input name="id" type="hidden" value="<?= htmlentities($category['id']) ?>">
    <label>
      <span>Category name <span class="required">*</span></span>
      <input type="text" name="name" value="<?= htmlentities($category['name']) ?>" placeholder="Enter category name">
    </label>

    <label>
      <span>Slug category <span class="required">*</span></span>
      <input type="text" name="slug" value="<?= htmlentities($category['slug']) ?>" placeholder="Enter category slug">
    </label>

    <div class="post-actions">
        <button type="submit" class="btn primary">Edit category</button>
    </div>
  </form>
</div>
<?php else : ?>
    <div>No data to display.</div>
<?php endif;?>    