<?php 
    $category = $params['category'] ?? null;
?>

<h1>Do you want to delete the category: <?= htmlentities($category['name']) ?>?</h1>

<?php if ($category): ?>
<form action="./?controller=adminCategory&action=delete" method="POST">
    <input type="hidden" name="id" value="<?= htmlentities($category['id']) ?>">
    <button type="submit" class="btn primary">Delete category</button>
</form>
<?php else : ?>
    <p>No categories to display.</p>
<?php endif;?>    

<p class="mt25"><a class="url-style" href="./?controller=adminCategory&action=list">⬅️ No, go back to the list</a></p>