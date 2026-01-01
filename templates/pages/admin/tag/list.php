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
        echo "<span class='alert-text'>Tag removed successfully!</span>";
        break;
    case "edit":
        echo "<span class='alert-text'>Tag updated successfully!</span>";
        break;   
    case "create":
        echo "<span class='alert-text'>Tag successfully created!</span>";
        break;       
    }
?>
</div>
<?php endif;?>

<h1>Tag list</h1>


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
        <?php foreach ($list as $tag) : ?>
            <tr>
                <td><?= htmlentities($tag['id']) ?></td>
                <td><?= htmlentities($tag['name']) ?></td>
                <td>
                    <a href="./?controller=adminTag&action=show&id=<?= htmlentities($tag['id']) ?>" class="action-btn edit">👁️</a>
                    <a href="./?controller=adminTag&action=edit&id=<?= htmlentities($tag['id']) ?>" class="action-btn edit">✏️</a>
                    <a href="./?controller=adminTag&action=delete&id=<?= htmlentities($tag['id']) ?>" class="action-btn delete">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php if ($pages > 1) : ?>
<ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++) : ?>
  <li><a href="./?controller=adminTag&action=list&page=<?= $i ?>" class="active"><?= $i ?></a></li>
    <?php endfor;?>
</ul>
<?php endif;?>
<?php else : ?>
    <div><a class="url-style" href="./?controller=adminTag&action=create">Add first tag</a></div> 
<?php endif;?>    


