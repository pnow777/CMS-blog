<?php 
$list = $params['list'] ?? [];
$pages = $params['page']['pages'] ?? 1;
$pageNumber = $params['page']['number'] ?? 1;
$message = $params['message'] ?? null;
?>
<?php if (!empty($params['success'])) : ?>
  <div class="alert success">
    <span class="alert-icon">✅</span>
<?php
    switch ($params['success']) {
    case "delete":
        echo "<span class='alert-text'>Entry successfully deleted!</span>";
        break;
    case "edit":
        echo "<span class='alert-text'>Entry successfully updated!</span>";
        break;   
    case "create":
        echo "<span class='alert-text'>Entry successfully created!</span>";
        break;       
    }
?>
</div>
<?php endif;?>


<h1>List of entries</h1>
<?php if ($list) : ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Date of creation</th>
            <th>Category</th>
            <th>Shares</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($list as $entry) : ?>
            <tr>
                <td><a class="url-style" href="./?controller=adminEntry&action=show&id=<?= $entry['id'] ?>"><?= htmlspecialchars($entry['title']) ?></a></td>
                <td><?= htmlentities(date('Y-m-d', strtotime($entry['created']))) ?></td>
                <td><?= htmlspecialchars($entry['category_name'] ?? 'No category') ?></td>
                <td>
                    <a href="./?controller=adminEntry&action=show&id=<?= htmlentities($entry['id']) ?>" class="action-btn edit">👁️</a>
                    <a href="./?controller=adminEntry&action=edit&id=<?= htmlentities($entry['id']) ?>" class="action-btn edit">✏️</a>
                    <a href="./?controller=adminEntry&action=delete&id=<?= htmlentities($entry['id']) ?>" class="action-btn delete">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php if ($pages > 1) : ?>
<ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++) : ?>
  <li><a href="./?controller=adminEntry&action=list&page=<?= $i ?>" class="active"><?= $i ?></a></li>
    <?php endfor;?>
</ul>
<?php endif;?>
<?php elseif ($message) : ?>
    <?= $message ?>
<?php else : ?>
    <p><a class="url-style" href="./?controller=adminEntry&action=create">Add your first entry</a></p>
<?php endif; ?>