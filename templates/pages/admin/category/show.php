<?php 
$category = $params['category'] ?? null;
$entries = $params['entries'] ?? null;
?>

<div class="category-view-full">
    <h1 class="page-title">Category: <?= htmlentities($category['name']) ?></h1>

    <div class="category-meta">
        <p><strong>Slug:</strong> <?= htmlentities($category['slug']) ?></p>
        <p><strong>Number of entries:</strong> <?= count($entries) ?></p>
    </div>

    <?php if ($entries) : ?>
        <div class="entries-list">
            <?php foreach ($entries as $entry) : ?>
                <article class="post-card">
                    <div class="post-body">
                        <h2 class="post-title"><a class="url-style" href="./?controller=adminEntry&action=show&id=<?= htmlentities($entry['id']) ?>"><?= htmlentities($entry['title']) ?></a></h2>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p>No entries in this category.</p>
    <?php endif; ?>
</div>