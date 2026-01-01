<?php
$entries = $params['countEntries'] ?? 0;
$categories = $params['countCategories'] ?? 0;
$tags = $params['countTags'] ?? 0;
?>

<div class="stats-page">
    <div class="stats-counters">
        <div class="stat-card">
            <h2><?= htmlentities($entries) ?></h2>
            <p>Total number of entries</p>
        </div>
        <div class="stat-card">
            <h2><?= htmlentities($categories) ?></h2>
            <p>Total number of categories</p>
        </div>
        <div class="stat-card">
            <h2><?= htmlentities($tags) ?></h2>
            <p>Total number of tags</p>
        </div>
    </div>
</div>