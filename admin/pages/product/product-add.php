<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-category.php';
require_once LIB_DIR . '/database/model-brand.php';
require_once LIB_DIR . '/database/model-product.php';
require_once LIB_DIR . '/uploads.php';
$categoryModel = new CategoryModel();
$categories = $categoryModel->getAll();
$brandModel = new BrandModel();
$brands = $brandModel->getAll();


$productModel = new ProductModel();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    try {
      $productName = trim($_POST['product_name'] ?? '');

      $alias = createAlias($productName);

        // ✅ Xử lý upload ảnh trước
        $uploadResult = uploadImage('image');

        if ($uploadResult['status'] === 'error') {
            // Nếu có lỗi, ném ra ngoại lệ với thông báo lỗi
            throw new Exception($uploadResult['message']);
        }

        // Nếu upload thành công, lấy tên file
        $uploadedFileName = $uploadResult['filename'];
        // Lấy dữ liệu từ form
        $data = [
            'product_name' => trim($_POST['product_name'] ?? ""),
            'cat_id'       => $_POST['cat_id'] ?? "",
            'brand_id'     => $_POST['brand_id'] ?? "",
            'price'        => $_POST['price'] ?? "",
            'sale_price'   => $_POST['sale_price'] ?? "",
            'detail'       => $_POST['detail'] ?? "",
            'summary'      => $_POST['summary'] ?? "",
            'image'        => $uploadedFileName ?? "",
            'tag'          => $_POST['tag'] ?? "",
            'status'       => isset($_POST['status']) ? 1 : 0,
            'launch_date'  => $_POST['launch_date'] ?? null
        ];

        // Gọi model để thêm sản phẩm
        $newId = $productModel->add($data); //goi ham add
      

        $message = "Thêm sản phẩm thành công! ID = $newId";
    } catch (Exception $e) 
    {
        $message = "Lỗi: " . nl2br($e->getMessage());
    }
}
$tittle="Add Product";
ob_start();
?>
<div class="container m-5">
    <h3 class="text-center">Thêm sản phẩm</h3>

    <form action="<?php echo BASE_URL . 'admin/product/save'; ?>" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text" name="product_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Alias</label>
            <input type="text" name="alias" class="form-control" required>
        </div>

        <div class="form-group">
        <label for="cat_id">Category</label>
        <select class="form-control" id="cat_id" name="cat_id" required>
          <option value="">Select Category</option>
           <?php foreach ($categories as $c): ?>
              <option value="<?php echo $c['cat_id']; ?>"><?php echo htmlspecialchars($c['cat_name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="brand_id">Brand</label>
        <select class="form-control" id="brand_id" name="brand_id" required>
          <option value="">Select Brand</option>
           <?php foreach ($brands as $b): ?>
              <option value="<?php echo $b['brand_id']; ?>"><?php echo htmlspecialchars($b['brand_name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

        <div class="form-group">
            <label>Mô tả chi tiết</label>
            <textarea name="detail" class="form-control" id="editor" rows="4"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Giá</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>

            <div class="form-group col-md-6">
                <label>Giá khuyến mãi (sale_price)</label>
                <input type="number" step="0.01" name="sale_price" class="form-control" placeholder="(Không bắt buộc)">
            </div>
        </div>

        <div class="form-group">
            <label>Ngày ra mắt (launch_date)</label>
            <input type="datetime-local" name="launch_date" class="form-control" placeholder="(Không bắt buộc)">
        </div>

        <div class="form-group">
            <label>Hình ảnh</label>
            <input type="file" name="image" class="form-control-file">
        </div>

        <div class="form-group">
            <label>Tag</label>
            <input type="text" name="tag" class="form-control" placeholder="VD: new, hot, sale">
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="status" class="form-control" required>
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>
        <div class="form-group">
            <label for="view">View Count</label>
            <input type="number" class="form-control" id="view" name="view" value="0">
        </div>

        <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
        <button type="reset" class="btn btn-secondary">Nhập lại</button>

    </form>
</div>


<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR.'layout1.php';
?>