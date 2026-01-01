<?php if (!empty($params['error'])) : ?>
  <div class="alert warning">
    <span class="alert-icon">⚠️</span>
<?php
    switch ($params['error']) {
    case "entrynotfound":
        echo "<span class='alert-text'>No such entry found</span>";
        break;
    case "missingid":
        echo "<span>Incorrect ID</span>";
        break;
    }
?>
</div>
<?php endif;?>
<h1>Dashboard</h1>
<p>Hello! Today is <?= date('l H:i') ?>. Use the tabs below to develop your blog</p>


<section class="dashboard-actions">
  <div class="action-card">
    <div class="action-icon">📝</div>
    <h2>Add entry</h2>
    <p>Create a new post.</p>
    <a href="./?controller=adminEntry&action=create" class="btn primary">New entry</a>
  </div>

  <div class="action-card">
    <div class="action-icon">📂</div>
    <h2>Add category</h2>
    <p>Organize your posts by topic.</p>
    <a href="./?controller=adminCategory&action=create" class="btn primary">New category</a>
  </div>

  <div class="action-card">
    <div class="action-icon">🏷️</div>
    <h2>Add tag</h2>
    <p>Help users find content faster.</p>
    <a href="./?controller=adminTag&action=create" class="btn primary">New tag</a>
  </div>
</section>