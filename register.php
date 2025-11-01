<?php
// Hide all PHP warnings / notices from showing in the browser
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/header.php';

// ✅ Initialize variables to prevent "undefined variable" warnings
$errors = $errors ?? [];
$success = $success ?? '';
$username = $username ?? '';
$email = $email ?? '';
?>

<!-- Yukke Sports - Register Page -->
<div class="auth-page">
  <div class="auth-container">
    <h2>Join <span class="brand">Yukke Sports</span></h2>
    <p class="subtitle">Create your free account and start shopping the latest gear.</p>

    <?php if (!empty($errors)): ?>
      <div class="error">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success"><?php echo htmlspecialchars($success); ?></div>
      <p class="redirect-text">
        🎉 Registration successful! <a href="login.php">Go to login</a>
      </p>
    <?php else: ?>
      <form method="post" action="register.php" novalidate>
        <div class="form-row">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required placeholder="Enter your username"
                 value="<?php echo htmlspecialchars($username ?? ''); ?>">
        </div>

        <div class="form-row">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="your@email.com"
                 value="<?php echo htmlspecialchars($email ?? ''); ?>">
        </div>

        <div class="form-row">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <div class="form-row">
          <label for="password2">Confirm Password</label>
          <input type="password" id="password2" name="password2" required placeholder="Confirm your password">
        </div>

        <button type="submit">Create My Account</button>
      </form>

      <p class="login-text">Already have an account? <a href="login.php">Login here</a></p>
    <?php endif; ?>
  </div>
</div>

</main>
<footer>
  <p>&copy; <?php echo date('Y'); ?> Yukke Sports. All rights reserved.</p>
</footer>
</body>
</html>
