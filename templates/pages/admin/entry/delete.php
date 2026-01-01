<?php 
    $entry = $params['entry'] ?? [];
?>

<h1>Do you want to delete the entry: <?= htmlentities($entry['title']) ?></h1>

<?php if ($entry): ?>
<form action="./?controller=adminEntry&action=delete" method="POST">
    <input type="hidden" name="id" value="<?= htmlentities($entry['id']) ?>">
    <button type="submit" class="btn primary">Delete entry</button>
</form>
<?php else : ?>
    <p>No entry to display</p>
<?php endif;?>    

<p class="mt25"><a class="url-style" href="./?controller=adminEntry&action=list">⬅️ No, go back to the list</a></p>