<?php
require_once LIB_DIR . '/cart.php';
require_once LIB_DIR . '/auth.php';

// Giỏ hàng theo user: bắt buộc đăng nhập
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = BASE_URL . 'cart';
    header('Location: ' . BASE_URL . 'user/login');
    exit;
}

$cart = cart_get();
$totals = cart_totals();

$title = "Giỏ hàng";
ob_start();
?>

<section class="products" style="max-width:1100px;margin:0 auto">
    <h2 class="section-title">Giỏ hàng</h2>

    <?php if (empty($cart)): ?>
        <div style="padding:18px;border:1px solid rgba(255,255,255,.08);border-radius:14px;background:rgba(15,23,42,.4)">
            <p style="margin:0;color:var(--muted)">Giỏ hàng của bạn đang trống.</p>
            <div style="margin-top:12px">
                <a class="btn" href="<?php echo BASE_URL . 'product'; ?>">Tiếp tục mua sắm</a>
            </div>
        </div>
    <?php else: ?>

        <?php if (!empty($_SESSION['cart_msg'])): ?>
            <div style="margin:10px 0;padding:10px 12px;border-radius:12px;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.25)">
                <?php echo htmlspecialchars((string)$_SESSION['cart_msg']); unset($_SESSION['cart_msg']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_URL . 'cart/update'; ?>">
            <div style="overflow:auto;border:1px solid rgba(255,255,255,.08);border-radius:14px">
                <table style="width:100%;border-collapse:collapse;min-width:720px">
                    <thead>
                        <tr style="background:rgba(15,23,42,.6)">
                            <th style="text-align:left;padding:12px">Sản phẩm</th>
                            <th style="text-align:right;padding:12px">Đơn giá</th>
                            <th style="text-align:center;padding:12px">Số lượng</th>
                            <th style="text-align:right;padding:12px">Tạm tính</th>
                            <th style="text-align:center;padding:12px">Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $pid => $it): ?>
                            <?php
                                $qty = (int)($it['qty'] ?? 0);
                                $price = (float)($it['price'] ?? 0);
                                $line = $qty * $price;
                                $img = !empty($it['image'])
                                    ? (PATH_TO_IMAGES . $it['image'])
                                    : (PATH_TO_ASSETS . '/img/hinh1.jpg');
                            ?>
                            <tr data-price="<?php echo (float)$price; ?>" data-pid="<?php echo (int)$pid; ?>" style="border-top:1px solid rgba(255,255,255,.06)">
                                <td style="padding:12px">
                                    <div style="display:flex;gap:12px;align-items:center">
                                        <img src="<?php echo htmlspecialchars($img); ?>" alt="" style="width:86px;height:60px;object-fit:cover;border-radius:10px" />
                                        <div>
                                            <div style="font-weight:800">
                                                <a href="<?php echo BASE_URL . 'detail?product=' . urlencode((string)$it['alias']); ?>" style="color:inherit;text-decoration:none">
                                                    <?php echo htmlspecialchars((string)$it['name']); ?>
                                                </a>
                                            </div>
                                            <div style="color:var(--muted);font-size:13px">Mã: #<?php echo (int)$it['product_id']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding:12px;text-align:right;white-space:nowrap">
                                    <?php echo number_format($price, 0, ',', '.'); ?> đ
                                </td>
                                <td style="padding:12px;text-align:center">
                                    <input
                                        type="number"
                                        name="qty[<?php echo (int)$pid; ?>]"
                                        value="<?php echo $qty; ?>"
                                        min="0"
                                        style="width:90px;padding:8px 10px;border-radius:10px;border:1px solid rgba(255,255,255,.14);background:rgba(15,23,42,.35);color:#fff"
                                    />
                                </td>
                                <td style="padding:12px;text-align:right;white-space:nowrap">
                                    <span class="line-total"><?php echo number_format($line, 0, ',', '.'); ?> đ</span>
                                </td>
                                <td style="padding:12px;text-align:center">
                                    <a class="btn btn-ghost" href="<?php echo BASE_URL . 'cart/del?product_id=' . (int)$pid; ?>" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-top:14px">
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a class="btn btn-ghost" href="<?php echo BASE_URL . 'product'; ?>">⬅ Tiếp tục mua sắm</a>
                    <button class="btn" type="submit">Cập nhật giỏ</button>
                    <a class="btn btn-ghost" href="<?php echo BASE_URL . 'cart/clear'; ?>" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">Xóa hết</a>
                </div>

                <div style="min-width:320px;padding:14px 16px;border-radius:14px;border:1px solid rgba(255,255,255,.08);background:rgba(15,23,42,.4)">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;color:var(--muted)">
                        <span>Tạm tính</span>
                        <strong id="cart-subtotal" style="color:#fff"><?php echo number_format($totals['subtotal'], 0, ',', '.'); ?> đ</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px">
                        <span>Tổng cộng</span>
                        <strong id="cart-total"><?php echo number_format($totals['total'], 0, ',', '.'); ?> đ</strong>
                    </div>
                    <a class="btn" style="display:block;text-align:center" href="<?php echo BASE_URL . 'checkout'; ?>">Thanh toán</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</section>



<script>
(function(){
  const format = (n) => new Intl.NumberFormat('vi-VN').format(Math.round(n)) + ' đ';
  const calc = () => {
    let subtotal = 0;
    document.querySelectorAll('tr[data-price]').forEach((row) => {
      const price = parseFloat(row.dataset.price || '0');
      const inp = row.querySelector('input[type="number"]');
      let qty = parseInt((inp && inp.value) ? inp.value : '0', 10);
      if (!Number.isFinite(qty) || qty < 0) qty = 0;
      const line = price * qty;
      subtotal += line;
      const lineEl = row.querySelector('.line-total');
      if (lineEl) lineEl.textContent = format(line);
    });
    const subEl = document.getElementById('cart-subtotal');
    const totalEl = document.getElementById('cart-total');
    if (subEl) subEl.textContent = format(subtotal);
    if (totalEl) totalEl.textContent = format(subtotal);
  };

  document.querySelectorAll('input[name^="qty["]').forEach((inp) => {
    inp.addEventListener('input', calc);
    inp.addEventListener('change', calc);
  });

  // tính ngay khi load
  calc();
})();
</script>

<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout1.php");
?>
