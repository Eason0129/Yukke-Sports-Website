<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="hero" style="background: url('images/hero-banner.jpg') center/cover no-repeat; height: 400px; display:flex; align-items:center; justify-content:center; color:white;">
  <h1 style="font-size:2.5em; text-shadow:0 2px 6px rgba(0,0,0,0.7);">Yukke Sports — Gear Up & Go</h1>
</div>

<div class="container">
  <h2>Explore Our Categories</h2>
  <div class="grid-categories">
    <a class="card" href="products.php?cat=shoes">
      <img src="images/cat-shoes.jpg" alt="Shoes">
      <h3>Shoes</h3>
    </a>
    <a class="card" href="products.php?cat=apparel">
      <img src="images/cat-apparel.jpg" alt="Apparel">
      <h3>Apparel</h3>
    </a>
    <a class="card" href="products.php?cat=accessories">
      <img src="images/cat-accessories.jpg" alt="Accessories">
      <h3>Accessories</h3>
    </a>
  </div>
</div>

</main>
</body>
</html>
