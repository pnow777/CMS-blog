<?php 
  $siteName = $params['name']['site'] ?? '';
  $siteLogo = $params['image']['logo'] ?? '';
  $siteHeading = $params['title']['heading'] ?? '';
  $siteDescription = $params['text']['description'] ?? '';
?>

<?php if (!empty($params['success'])) : ?>
  <div class="alert success">
    <span class="alert-icon">✅</span>
<?php
    switch ($params['success']) {
    case "update":
        echo "<span class='alert-text'>Settings updated successfully</span>";
        break;  
    }
?>
</div>
<?php endif;?>

<h1>Show settings</h1>

<div class="tabs-container">
  <div class="tabs-nav">
    <button class="tab-btn active" data-tab="tab-logo">Logo</button>
    <button class="tab-btn" data-tab="tab-title">Website name</button>
    <button class="tab-btn" data-tab="tab-global">Global</button>
  </div>

  <div class="tabs-content">
    <div id="tab-logo" class="tab-panel active">
      <form method="POST" action="./?controller=adminSettings&action=show" class="form-card" enctype="multipart/form-data">
      <input type="hidden" name="action_type" value="logo">
      <label>
          <span>Add a logo</span>
          <input type="file" name="logo">
        </label>
        <button type="submit" class="btn primary">Save logo</button>
        <div>
            <?php if ($siteLogo) : ?>
              Added logo:
              <img class="admin-site-logo" src="/public/uploads/<?= htmlentities($siteLogo) ?>" alt="<?php if ($siteName) : ?><?= htmlentities($siteName) ?><?php endif;?>">
            <?php endif;?>
        </div>
      </form>
    </div>

    <div id="tab-title" class="tab-panel">
      <form method="POST" action="./?controller=adminSettings&action=show" class="form-card">
      <input type="hidden" name="action_type" value="site">
      <label>
          <span>Set a site name</span>
          <input 
          <?php if ($siteName) : ?>value="<?= htmlentities($siteName) ?>"<?php endif;?>
          type="text" name="site" placeholder="Enter a website title">
        </label>
        <button type="submit" class="btn primary">Save the name</button>
      </form>
    </div>


    <div id="tab-global" class="tab-panel">
      <form method="POST" action="./?controller=adminSettings&action=show" class="form-card">
      <input type="hidden" name="action_type" value="heading">
      <label>
          <span>Set a global heading</span>
          <input
          <?php if ($siteHeading) : ?>value="<?= htmlentities($siteHeading) ?>"<?php endif;?>
          type="text" name="heading" placeholder="Enter a global heading">
        </label>      
        <button type="submit" class="btn primary">Save heading</button>
      </form>
      <form method="POST" action="./?controller=adminSettings&action=show" class="form-card">
      <input type="hidden" name="action_type" value="description">
      <label>
          <span>Set a global description</span>
          <input
          <?php if ($siteDescription) : ?>value="<?= htmlentities($siteDescription) ?>"<?php endif;?>
          type="text" name="description" placeholder="Enter a global description">
        </label>       
        <button type="submit" class="btn primary">Save description</button>
      </form>      
    </div>
  </div>
</div>

