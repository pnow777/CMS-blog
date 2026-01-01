<?php 
  $information = $params['information'] ?? false;
?>
<section class="login-wrapper">
  <form method="POST" action="./?controller=admin&action=login" class="login-form">
    <?php if ($information) : ?>
      <p class="muted small">Failed to log in.</p>
    <?php endif;?>
    <p class="muted small">Log in to manage your content.</p>

    <label>
      <span>Login</span>
      <input type="text" name="login" placeholder="Enter your login" required>
    </label>

    <label>
      <span>Password</span>
      <input type="password" name="password" placeholder="••••••••" required>
    </label>

    <button type="submit" class="btn primary">Log in</button>
  </form>
</section>