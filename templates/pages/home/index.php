<?php 
    $list = $params['list'] ?? null;
?>
<h1>Home</h1>
<?php if ($list) : ?>
  <?php foreach ($list as $entry) : ?>
    <?php
      $image = !empty($entry['file_name']) 
        ? htmlentities($entry['file_name'])
        : 'placeholder.jpg';
    ?>
  <article class="post-card">
    <a href="/post/<?= htmlentities($entry['slug']) ?>">  
    <img loading="lazy" src="/public/uploads/<?= $image ?>" class="post-img"
      alt="<?= htmlentities($entry['title']) ?>">
    </a>
      <div class="post-body">
      <h2 class="post-title">
        <a class="url-style" href="/post/<?= htmlentities($entry['slug']) ?>">
          <?= htmlentities($entry['title']) ?>
        </a>  
      </h2>
      <div class="post-meta">
        <span><?= htmlentities(date($entry['created'])) ?></span>
        <a class="url-style" href="/post/<?= htmlentities($entry['slug']) ?>">Read more</a>
      </div>
    </div>
  </article>         
  </article>
  <?php endforeach;?>
<?php else : ?>
  <p>No entries have been published.</p>      
<?php endif;?>    







