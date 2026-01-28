
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php echo BASE_URL ?>admin" class="brand-link">
      <span class="brand-text font-weight-light">DASHBOARD</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Alexander Pierce</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">





        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Product
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/product/add" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ADD</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/product"class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>LIST</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/product/trash" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>TRASH</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="<?php echo BASE_URL ?>admin/order" class="nav-link">
              <i class="nav-icon fas fa-shopping-cart"></i>
              <p>Order</p>
            </a>
          </li>

   <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Catergory
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/category/add" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ADD</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/category"class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>LIST</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/category/trash" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>TRASH</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-newspaper"></i>
              <p>
                News
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/news/add" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ADD</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/news" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>LIST</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo BASE_URL ?>admin/news-type" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>TYPES</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>