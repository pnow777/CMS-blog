<?php if ($params['message']) : ?>
    <div class="alert warning">
    <span class="alert-icon">⚠️</span>
    <span class="alert-text"><?= htmlentities($params['message']) ?></span>
    </div>
<?php endif;?>

