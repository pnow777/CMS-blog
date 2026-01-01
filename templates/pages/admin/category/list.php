<?php 
$list = $params['list'] ?? [];
$pages = $params['page']['pages'] ?? 1;
$pageNumber = $params['page']['number'] ?? 1;
?>
<?php if (!empty($params['success'])) : ?>
  <div class="alert success">
    <span class="alert-icon">✅</span>
<?php
    switch ($params['success']) {
    case "delete":
        echo "<span class='alert-text'>Category successfully deleted!</span>";
        break;
    case "edit":
        echo "<span class='alert-text'>Category successfully updated!</span>";
        break;   
    case "create":
        echo "<span class='alert-text'>Category successfully created!</span>";
        break;       
    }
?>
</div>
<?php endif;?>

<h1>Category list</h1>


<?php if ($list) : ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Shares</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($list as $category) : ?>
            <tr>
                <td><?= htmlentities($category['id']) ?></td>
                <td><?= htmlentities($category['name']) ?></td>
                <td>
                    <a href="./?controller=adminCategory&action=show&id=<?= htmlentities($category['id']) ?>" class="action-btn edit">👁️</a>
                    <a href="./?controller=adminCategory&action=edit&id=<?= htmlentities($category['id']) ?>" class="action-btn edit">✏️</a>
                    <a href="./?controller=adminCategory&action=delete&id=<?= htmlentities($category['id']) ?>" class="action-btn delete">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php if ($pages > 1) : ?>
<ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++) : ?>
  <li><a href="./?controller=adminCategory&action=list&page=<?= $i ?>" class="active"><?= $i ?></a></li>
    <?php endfor;?>
</ul>
<?php endif;?>
<?php else : ?>
    <div><a class="url-style" href="./?controller=adminCategory&action=create">Add category</a></div> 
<?php endif;?>    


