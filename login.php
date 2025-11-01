<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="login-page">
  <div class="auth-container">
    <div class="logo-section">
      <img src="images/yukke-logo.png" alt="Yukke Sports" class="logo">
      <h2><span class="brand">Yukke</span> Sports</h2>
      <p class="subtitle">Welcome back, athlete!</p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="error"><?php echo htmlspecialchars($errors[0]); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <div class="form-row">
        <label>Email Address</label>
        <input type="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
      </div>
      <div class="form-row">
        <label>Password</label>
        <div class="password-wrapper">
          <input type="password" name="password" id="password" required>
          <span class="toggle-password" onclick="togglePassword()">👁</span>
        </div>
      </div>
      <button type="submit">Login</button>
      <p class="login-text">Don’t have an account? <a href="register.php">Register here</a>.</p>
    </form>
  </div>
</div>

<script>
function togglePassword() {
  const pwd = document.getElementById('password');
  pwd.type = pwd.type === 'password' ? 'text' : 'password';
}
</script>

</main>
</body>
</html>
