<?php 
  ob_start();
  include("partials/header.php");
  
?>
<?php include("partials/sidebar.php") ?>
<?php 
    if(isset($_SESSION['profile_updates'])){
        echo ' <script>
            Toastify({
            text: "Profile updated successfully",
            duration: 5000,
            progressBar : true,
            close: true,
            gravity: "top", // top or bottom
            position: "right", // left, center or right
            backgroundColor: "#014004ff",
            stopOnFocus: true
            }).showToast()
            </script>
        ';
        unset($_SESSION['profile_updates']);
    }
?>
<?php
    if(isset($_SESSION['login'])){
        echo ' <script>
        Toastify({
        text: "Login successfully",
        duration: 5000,
        progressBar : true,
        close: true,
        gravity: "top", // top or bottom
        position: "right", // left, center or right
        backgroundColor: "#014004ff",
        stopOnFocus: true
        }).showToast()
        </script>
        ';
        unset($_SESSION['login']);
    }
?>
    <div class="container mt-5">
      <div class="row">
        <div class="col-lg-4 shadow my-4 mx-2 p-3 rounded sect">
            <h4>Products out of stock</h4>
            <!-- fetch data for low stock -->
             <?php 

             $out_stock = mysqli_query($conn, "SELECT inventory.*, products.name AS product_name FROM inventory JOIN products ON inventory.product_id = products.id WHERE available_qty < 5 LIMIT 5" );
             $row = mysqli_num_rows($out_stock);
             if($row > 0){
              while($fetch = mysqli_fetch_assoc($out_stock)){
                ?>
                 <span style="text-transform: capitalize;"><?php echo $fetch['product_name'] ?></span>
                <?php
              }
             }

             ?>
           
        </div>
        <div class="col-lg-4 shadow my-4 rounded p-3 mx-2 sect">
            <h4>Products recently added</h4>
            <?php 
              $select_pdt = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
              $count_pdt = mysqli_num_rows($select_pdt);
              if($count_pdt > 0){
                while($fetch_pdt = mysqli_fetch_assoc($select_pdt)){
                  ?>
                  <span style="text-transform: capitalize;"><?php echo $fetch_pdt['name'] ?></span>
                  <?php
                }
              }
            ?>
            
        </div>
        <div class="col-lg-3 shadow my-4 rounded p-3 mx-2 sect">
            <h4>Products recently used</h4>
            <?php 
              $select_recent_pdt = mysqli_query($conn, 'SELECT usage_logs.*, products.name AS productName from usage_logs JOIN products ON usage_logs.product_id = products.id ORDER BY usage_date DESC LIMIT 5');
              $rows = mysqli_num_rows($select_recent_pdt);
              if($rows > 0){
                while($fetch_recent = mysqli_fetch_assoc($select_recent_pdt)){
                  ?>
                  <span style="text-transform: capitalize;"><?php echo $fetch_recent['productName'] ?></span>
                  <?php
                }
              }
            ?>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mb-5">
          <h2>📊 Low Stock Products</h2>
          <canvas id="lowStockChart"></canvas>
          <!-- graphs -->
           <?php
              $graph_query = "SELECT products.name AS product_name, inventory.available_qty 
                        FROM inventory 
                        JOIN products ON inventory.product_id = products.id 
                        ORDER BY inventory.available_qty ASC 
                        LIMIT 5";

              $result = mysqli_query($conn, $graph_query);

              $product_names = [];
              $quantities = [];

              while($row = mysqli_fetch_assoc($result)) {
                  $product_names[] = $row['product_name'];
                  $quantities[] = $row['available_qty'];
              }

              // Convert PHP arrays to JSON for Chart.js
              $product_names_json = json_encode($product_names);
              $quantities_json = json_encode($quantities);
            ?>
            <!-- script code -->
             <script>
              const ctx = document.getElementById('lowStockChart').getContext('2d');
              const lowStockChart = new Chart(ctx, {
                  type: 'bar', // you can try 'pie' or 'line' too
                  data: {
                      labels: <?php echo $product_names_json; ?>,
                      datasets: [{
                          label: 'Available Quantity',
                          data: <?php echo $quantities_json; ?>,
                          backgroundColor: 'rgba(255, 99, 132, 0.5)',
                          borderColor: 'rgba(255, 99, 132, 1)',
                          borderWidth: 1,
                          borderRadius: 8
                      }]
                  },
                  options: {
                      responsive: true,
                      plugins: {
                          legend: { display: false },
                          title: {
                              display: true,
                              text: 'Products Nearly Out of Stock'
                          }
                      },
                      scales: {
                          y: {
                              beginAtZero: true,
                              ticks: { stepSize: 1 }
                          }
                      }
                  }
              });
              </script>


          <div class="chart-container">
            <canvas id="lowStockChart"></canvas>
          </div>
        </div>
      </div>
    </div>

<?php include("partials/footer.php") ?>
