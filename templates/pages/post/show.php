<?php
    $entry = $params['entry'];
    $image = !empty($entry['file_name'])
    ? htmlentities($entry['file_name']) : 'placeholder.jpg';
?>


<?php if ($entry) : ?>
<img loading="lazy" class="article-image single" src="/public/uploads/<?= $image ?>"
alt="<?= htmlentities($entry['title']) ?>">
<div>Date: <?= date('Y-m-d', strtotime($entry['created'])) ?></div>
<h1 class="article-heading"><?= htmlentities($entry['title']) ?></h1>
<div class="article-content">
    <?= $entry['content'] ?>
</div>
<?php endif;?>