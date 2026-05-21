<footer class="bg-dark text-light mt-5 pt-5 pb-3">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-3">
        <h5><?= SITE_NAME ?></h5>
        <p class="small">Curated gifts, jewelry, fashion accessories, and footwear for every occasion. Quality you can trust, prices you'll love.</p>
      </div>
      <div class="col-md-2 mb-3">
        <h6>Shop</h6>
        <ul class="list-unstyled small">
          <li><a class="text-light text-decoration-none" href="<?= SITE_URL ?>/shop.php?category=gifts">Gifts</a></li>
          <li><a class="text-light text-decoration-none" href="<?= SITE_URL ?>/shop.php?category=jewelry">Jewelry</a></li>
          <li><a class="text-light text-decoration-none" href="<?= SITE_URL ?>/shop.php?category=accessories">Accessories</a></li>
          <li><a class="text-light text-decoration-none" href="<?= SITE_URL ?>/shop.php?category=footwear">Footwear</a></li>
        </ul>
      </div>
      <div class="col-md-3 mb-3">
        <h6>Help</h6>
        <ul class="list-unstyled small">
          <li><a class="text-light text-decoration-none" href="#">Shipping & Returns</a></li>
          <li><a class="text-light text-decoration-none" href="#">FAQ</a></li>
          <li><a class="text-light text-decoration-none" href="#">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-md-3 mb-3">
        <h6>Follow Us</h6>
        <a class="text-light me-2" href="#"><i class="bi bi-facebook fs-4"></i></a>
        <a class="text-light me-2" href="#"><i class="bi bi-instagram fs-4"></i></a>
        <a class="text-light me-2" href="#"><i class="bi bi-twitter-x fs-4"></i></a>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="text-center small mb-0">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
