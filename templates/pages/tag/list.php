<?php 
$list = $params['list'] ?? [];
$pages = $params['page']['pages'] ?? 1;
$pageNumber = $params['page']['number'] ?? 1;
?>

<h1 class="page-title">Tags</h1>

<?php if ($list) : ?>
<div class="category-grid">
    <?php foreach ($list as $tag) : ?>
        <a href="/tag/<?= $tag['slug'] ?>" class="category-card">
            <div class="category-name"><?= htmlentities($tag['name']) ?></div>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($pages > 1) : ?>
<ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++) : ?>
        <li>
            <a 
                href="/tag/list?page=<?= $i ?>"
                class="<?= $i == $pageNumber ? 'active' : '' ?>"
            ><?= $i ?></a>
        </li>
    <?php endfor; ?>
</ul>
<?php endif; ?>
<?php else : ?>
<p>No tags to display.</p>
<?php endif; ?>