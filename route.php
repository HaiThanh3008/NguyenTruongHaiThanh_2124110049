<?php
$routes = [
  ''           => 'site/pages/others/home.php',
  'product'     => 'site/pages/product/product-list.php',
  'detail'      => 'site/pages/product/product-detail.php',
  'info'        => 'site/pages/others/info.php',
  'news'        => 'site/pages/news/news-list.php',
  'news-detail' => 'site/pages/news/news-detail.php',
  // CART
  'cart'        => 'site/pages/cart/cart.php',
  'cart/add'    => 'site/pages/cart/add.php',
  'cart/del'    => 'site/pages/cart/del.php',
  'cart/update' => 'site/pages/cart/update.php',
  'cart/clear'  => 'site/pages/cart/clear.php',
  'checkout'    => 'site/pages/cart/checkout.php',
  'invoice'     => 'site/pages/cart/invoice.php',
  'invoice/pdf' => 'site/pages/cart/invoice-pdf.php',
  'admin/product'=>'admin/pages/product/product-list.php',
  'admin/product/add'=>'admin/pages/product/product-add.php',
  'admin/product/save'=>'admin/pages/product/product-save.php',
  'admin/product/edit'=>'admin/pages/product/product-edit.php',
  'admin/product/delete'=>'admin/pages/product/product-delete.php',
  'admin/product/toggle'=>'admin/pages/product/product-toggle.php',
  'admin/product/remove'=>'admin/pages/product/product-remove.php',
  'admin/product/trash'=>'admin/pages/product/product-trash.php',
  'admin/product/restore'=>'admin/pages/product/product-restore.php',
  'admin'=>'admin/pages/product/dashboard.php',
  'admin/category'=>'admin/pages/category/category-list.php',
  'admin/category/add'=>'admin/pages/category/category-add.php',
  'admin/category/edit'=>'admin/pages/category/category-edit.php',
  'admin/category/delete'=>'admin/pages/category/category-delete.php',
  'admin/category/remove'=>'admin/pages/category/category-remove.php',
  'admin/category/trash'=>'admin/pages/category/category-trash.php',
    'admin/category/save'=>'admin/pages/category/category-save.php',
  'admin/category/toggle'=>'admin/pages/category/category-toggle.php',
  'admin/category/restore'=>'admin/pages/category/category-restore.php',

  // ADMIN ORDER
  'admin/order'        => 'admin/pages/order/order-list.php',
  'admin/order/detail' => 'admin/pages/order/order-detail.php',

  // ADMIN NEWS
  'admin/news'        => 'admin/pages/news/news-list.php',
  'admin/news/add'    => 'admin/pages/news/news-add.php',
  'admin/news/edit'   => 'admin/pages/news/news-edit.php',
  'admin/news/save'   => 'admin/pages/news/news-save.php',
  'admin/news/delete' => 'admin/pages/news/news-delete.php',
  'admin/news/toggle' => 'admin/pages/news/news-toggle.php',

  // ADMIN NEWS TYPES
  'admin/news-type'        => 'admin/pages/news-type/type-list.php',
  'admin/news-type/add'    => 'admin/pages/news-type/type-add.php',
  'admin/news-type/edit'   => 'admin/pages/news-type/type-edit.php',
  'admin/news-type/save'   => 'admin/pages/news-type/type-save.php',
  'admin/news-type/delete' => 'admin/pages/news-type/type-delete.php',
  'admin/news-type/toggle' => 'admin/pages/news-type/type-toggle.php',
'user/register'        => 'site/pages/auth/register.php',       // Trang đăng ký người dùng
  'user/login'           => 'site/pages/auth/login.php',          // Trang đăng nhập người dùng
  'user/logout'          => 'site/pages/auth/logout.php',         // Trang đăng xuất người dùng
  'user/profile'         => 'site/pages/auth/profile.php',        // Xem thông tin người dùng
  'user/change-password' => 'site/pages/auth/change-password.php' // Đổi mật khẩu người dùng
];
?>
