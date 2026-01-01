<?php 
$list = $params['list'] ?? [];
$pages = $params['page']['pages'] ?? 1;
$pageNumber = $params['page']['number'] ?? 1;
?>

<h1 class="page-title">Categories</h1>

<?php if ($list) : ?>
<div class="category-grid">
    <?php foreach ($list as $category) : ?>
        <a href="/category/<?= htmlentities($category['slug']) ?>" class="category-card">
            <div class="category-name"><?= htmlentities($category['name']) ?></div>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($pages > 1) : ?>
<ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++) : ?>
        <li>
            <a 
                href="/category/list?page=<?= $i ?>"
                class="<?= $i == $pageNumber ? 'active' : '' ?>"
            ><?= $i ?></a>
        </li>
    <?php endfor; ?>
</ul>
<?php endif; ?>

<?php else : ?>
<p>No categories to display.</p>
<?php endif; ?>