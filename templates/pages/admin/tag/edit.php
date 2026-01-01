<?php
$tag = $params['tag'] ?? [];
?>
<?php if ($tag) : ?>
<div class="form-wrapper">
  <form method="POST" action="./?controller=adminTag&action=edit" class="form-card">
    <input name="id" type="hidden" value="<?= htmlentities($tag['id']) ?>">
    <label>
      <span>Tag name <span class="required">*</span></span>
      <input type="text" name="name" value="<?= htmlentities($tag['name']) ?>" placeholder="Enter tag name">
    </label>

    <label>
      <span>Slug tag <span class="required">*</span></span>
      <input type="text" name="slug" value="<?= htmlentities($tag['slug']) ?>" placeholder="Enter slug tag">
    </label>

    <div class="post-actions">
        <button type="submit" class="btn primary">Edit tag</button>
    </div>
  </form>
</div>
<?php else : ?>
    <div>No data to display</div>
<?php endif;?>    