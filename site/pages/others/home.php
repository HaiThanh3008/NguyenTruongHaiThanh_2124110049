<?php
$title = "HaiThanhShop — Showroom xe";
ob_start();
?>

<div class="container">
  <?php
    // Simple banner slider (no admin page)
// Usage: put images into: /uploads/banners/
// Rule: hinhp_1 ... hinhp_100 (jpg/jpeg/png/webp)
$bannerDir = rtrim(UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . 'banners' . DIRECTORY_SEPARATOR;
if (!is_dir($bannerDir)) {
  @mkdir($bannerDir, 0777, true);
}

// Grab all matching files (any extension)
$bannerFiles = glob($bannerDir . 'hinhp_*.*', GLOB_NOSORT) ?: [];

// Keep only images + numeric suffix
$bannerFiles = array_values(array_filter($bannerFiles, function($p){
  if (!preg_match('/\.(jpe?g|png|webp)$/i', $p)) return false;
  return preg_match('/^hinhp_(\d+)\./i', basename($p));
}));

// numeric sort by suffix: hinhp_12.jpg
usort($bannerFiles, function($a, $b){
  $na = 0; $nb = 0;
  if (preg_match('/^hinhp_(\d+)\./i', basename($a), $m)) $na = (int)$m[1];
  if (preg_match('/^hinhp_(\d+)\./i', basename($b), $m)) $nb = (int)$m[1];
  return $na <=> $nb;
});

// Fallback if folder is empty
if (empty($bannerFiles)) {
  // fallback old banner (keep working if you haven't uploaded yet)
  $bannerUrls = [ PATH_TO_ASSETS . 'img/hinh1.jpg' ];
} else {
  $bannerUrls = array_map(function($absPath){
    return BASE_URL . 'uploads/banners/' . rawurlencode(basename($absPath));
  }, $bannerFiles);
}

?>

  <section class="banner">
    <div class="banner-slider" id="homeBanner" aria-label="Banner">
      <button class="banner-nav prev" type="button" aria-label="Ảnh trước">‹</button>
      <div class="banner-track">
        <?php foreach ($bannerUrls as $src): ?>
          <div class="banner-slide"><img src="<?php echo htmlspecialchars($src); ?>" alt="Banner"></div>
        <?php endforeach; ?>
      </div>
      <button class="banner-nav next" type="button" aria-label="Ảnh tiếp theo">›</button>
    </div>
  </section>

  <section class="hero">
    <div>
      <p>Danh sản phẩm cập nhật liên tục — lọc theo phân khúc, tầm giá và tìm kiếm theo tên.</p>
      <div class="cta">
        <a class="btn btn-primary" href="<?php echo BASE_URL . 'product'; ?>">Xem ngay</a>
      </div>
    </div>
    <div style="text-align:right">
      <div style="font-weight:950;font-size:20px">HaiThanh<span style="color:var(--accent)">Shop</span></div>
      <div style="color:var(--muted);font-weight:650;margin-top:6px">Hotline 0000 000 000</div>
    </div>
  </section>

  <?php
    include_once (INCLUDES_DIR . "/mod-topview-product.php");
    include_once (INCLUDES_DIR . "/mod-hot-product.php");
    include_once (INCLUDES_DIR . "/mod-new-product.php");
  ?>
</div>

<script>
(function(){
  const root = document.getElementById('homeBanner');
  if (!root) return;
  const track = root.querySelector('.banner-track');
  const slides = Array.from(root.querySelectorAll('.banner-slide'));
  const prev = root.querySelector('.banner-nav.prev');
  const next = root.querySelector('.banner-nav.next');
  if (!track || slides.length === 0) return;

  let i = 0;
  const go = (idx) => {
    i = (idx + slides.length) % slides.length;
    track.style.transform = `translateX(${i * -100}%)`;
  };

  prev && prev.addEventListener('click', () => go(i - 1));
  next && next.addEventListener('click', () => go(i + 1));

  // Optional autoplay (pause on hover)
  let timer = null;
  const start = () => {
    if (slides.length < 2) return;
    stop();
    timer = setInterval(() => go(i + 1), 5000);
  };
  const stop = () => { if (timer) clearInterval(timer); timer = null; };
  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', start);
  start();
})();
</script>
<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout2.php");
?>