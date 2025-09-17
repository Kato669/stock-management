<nav class='animated bounceInDown'>
    <ul>
      <li>
        <i class="fa-solid fa-house"></i>
        <a href='./index.php'>Dashboard</a>
      </li>
      <?php if($_SESSION['role'] === 'admin'): ?>
        <li class='sub-menu'>
          <a href='#'>
            <i class="fa-solid fa-user-tie"></i>
            Admin
            <div class='fa fa-caret-down right'></div>
          </a>
          <ul>
            <li>
              <i class="fa-solid fa-plus"></i>
              <a href='<?php echo SITEURL ?>add_admin.php'>Add Admin</a>
            </li>
            <li>
              <i class="fa-solid fa-eye"></i>
              <a href='./view_admin.php'>View Admin</a>
            </li>
          </ul>
        </li>
      <?php endif; ?>
      <li>
        <i class="fa-solid fa-user"></i>
        <a href='<?php echo SITEURL ?>product_user.php'>Product User</a>
      </li>
      <li class='sub-menu'>
        <a href='#'>
          <i class="fa-solid fa-layer-group"></i>
          Categories
          <div class='fa fa-caret-down right'></div>
        </a>
        <ul>
          <li>
            <i class="fa-solid fa-plus"></i>
            <a href='<?php echo SITEURL ?>add_category.php'>Add Category</a>
          </li>
          <li>
            <i class="fa-solid fa-eye"></i>
            <a href='<?php echo SITEURL ?>view_category.php'>View Category</a>
          </li>
        </ul>
      </li>
      <li class='sub-menu'>
        <a href='#'>
          <i class="fa-solid fa-bag-shopping"></i>
          Products
          <div class='fa fa-caret-down right'></div>
        </a>
        <ul>
          <li>
            <i class="fa-solid fa-plus"></i>
            <a href='<?php echo SITEURL ?>add_product.php'>Add Product</a>
          </li>
          <li>
            <i class="fa-solid fa-eye"></i>
            <a href='<?php echo SITEURL ?>view_product.php'>View Product</a>
          </li>
        </ul>
      </li>
      <li class='sub-menu'>
        <a href='#'>
          <i class="fa-solid fa-marker"></i>
          Stock Entries
          <div class='fa fa-caret-down right'></div>
        </a>
        <ul>
          <li>
            <i class="fa-solid fa-plus"></i>
            <a href='<?php echo SITEURL ?>new_stock.php'>Add New Stock</a>
          </li>
          <li>
            <i class="fa-solid fa-eye"></i>
            <a href='<?php echo SITEURL ?>view_stock.php'>View New Stock</a>
          </li>
        </ul>
      </li>
      <li class='sub-menu'>
        <a href='#'>
          <i class="fa-solid fa-cart-flatbed-suitcase"></i>
          Stock Used
          <div class='fa fa-caret-down right'></div>
        </a>
        <ul>
          <li>
            <i class="fa-solid fa-plus"></i>
            <a href='<?php SITEURL ?>used_stock.php'>Add Used Stock</a>
          </li>
          <li>
            <i class="fa-solid fa-eye"></i>
            <a href='<?php SITEURL ?>view_usedStock.php'>View Used Stock</a>
          </li>
        </ul>
      </li>
       <li>
        <i class="fa-solid fa-prescription-bottle"></i>
        <a href='<?php echo SITEURL?>inventory.php'>Inventory</a>
      </li>
      <!-- start report  -->
       <?php if($_SESSION['role'] === 'admin'): ?>
        <li class='sub-menu'>
          <a href='#'>
            <i class="fa-solid fa-book"></i>
            Reports
            <div class='fa fa-caret-down right'></div>
          </a>
          <ul>
            <li>
              <i class="fa-solid fa-eye"></i>
              <a href='#'>View Recent Reports</a>
            </li>
            <li>
              <i class="fa-solid fa-binoculars"></i>
              <a href='#'>View All Reports</a>
            </li>
            <li>
              <i class="fa-solid fa-pen-to-square"></i>
              <a href='#'>Generate New Report</a>
            </li>
          </ul>
        </li>
      <?php endif; ?>
      <!-- start ends -->
       
      
    </ul>
  </nav>
