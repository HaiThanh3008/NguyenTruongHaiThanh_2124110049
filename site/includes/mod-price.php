<div class="filter-box">
    <form method="GET" action="<?php echo BASE_URL . 'product'; ?>">
        <?php if (isset($_GET['cat'])): ?>
            <input type="hidden" name="cat" value="<?php echo (int)$_GET['cat']; ?>">
        <?php endif; ?>

        <label for="search">Tìm kiếm:</label>
        <input
            type="text"
            id="search"
            name="search"
            placeholder="Tìm theo tên..."
            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

        <label for="price-from">Giá từ:</label>
        <input
            type="number"
            id="price-from"
            name="min_price"
            placeholder="500.000.000đ"
            value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>">

        <label for="price-to">Đến:</label>
        <input
            type="number"
            id="price-to"
            name="max_price"
            placeholder="40.000.000.000đ"
            value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">

        <input type="submit" value="Lọc xe">
    </form>
</div>
