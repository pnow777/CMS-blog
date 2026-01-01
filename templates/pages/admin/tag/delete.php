<?php 
    $tag = $params['tag'] ?? [];
?>

<h1>Do you want to remove the tag: <?= htmlentities($tag['name']) ?></h1>

<?php if ($tag): ?>
<form action="./?controller=adminTag&action=delete" method="POST">
    <input type="hidden" name="id" value="<?= htmlentities($tag['id']) ?>">
    <button type="submit" class="btn primary">Remove tag</button>
</form>
<?php else : ?>
    <p>No tag to display</p>
<?php endif;?>    

<p class="mt25"><a class="url-style" href="./?controller=adminTag&action=list">⬅️ No, go back to the list</a></p>