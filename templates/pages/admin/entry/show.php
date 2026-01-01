<?php
    $entry = $params['entry'] ?? [];
?>
<div class="post-view-full">
    <?php if ($entry) : ?>

        <h1 class="page-title"><?= htmlentities($entry['title']) ?></h1>

        <div class="post-meta">
            <span>Date created: <?= htmlentities($entry['created']) ?></span> |
            <span>Category: <?= htmlentities($entry['category_name']) ?></span>
        </div>

        <?php
            $image = !empty($entry['file_name']) 
                ? '/public/uploads/' . htmlentities($entry['file_name']) 
                : '/public/uploads/placeholder.jpg';
        ?>
        <div class="post-img-wrapper">
            <img src="<?= $image ?>" alt="<?= htmlentities($entry['title']) ?>" class="post-img-full">
        </div>

        <div class="post-content-full"><?= $entry['content'] ?></div>

        <div class="post-actions">
            <a class="btn edit" href="./?controller=adminEntry&action=edit&id=<?= $entry['id'] ?>">✏️ Edit</a>
            <a class="btn delete" href="./?controller=adminEntry&action=delete&id=<?= $entry['id'] ?>">🗑️ Delete</a>
            <a class="btn small" href="./?controller=adminEntry&action=list">⬅️ Return to list</a>
        </div>
    <?php else : ?>
        <p>No data to display</p>
    <?php endif; ?>
</div>
