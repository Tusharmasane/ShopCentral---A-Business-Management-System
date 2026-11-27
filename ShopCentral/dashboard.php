<?php
include('./layout/head.php');

?>
  
      <!-- Main panel start -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-sm-12">
              <div class="home-tab">
                <div class="d-sm-flex align-items-center justify-content-between border-bottom">
                 
                 <!-- Top Row before line -->
                </div>
                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview"> 
                    <div class="row">
                     
                        <div class="col-md-3 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Total Products</h4>
                                        <div class="form-group">
                                            <h1 id="totalProducts" name="totalProducts"> </h1>
                                          
                                          
                                          
                                        </div>
                
                                </div>
                            </div>
                          </div>
                          <div class="col-md-3 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Total Categories</h4>
                                        <div class="form-group">
                                        <h1 id="totalCategories" name="totalCategories"> </h1>
                                            
                                        </div>
                
                                </div>
                            </div>
                          </div>
                          <div class="col-md-3 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Total Customers</h4>
                                        <div class="form-group">
                                        <h1 id="totalCustomers" name="totalCustomers"> </h1>
                                            
                                        </div>
                
                                </div>
                            </div>
                          </div>
                         




                     
                    </div>    <!--   // div row ends -->
                    <div class="row">
                          <div class="col-md-9 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Sales</h4>
                                    <div class="form-group">
                                        <label>Year</label>
                                        <select class="form-control" id="yearID" name="year" onchange="salesdata()">
                                            
                                          <option value='2022'>2022</option>
                                          <option value='2023'>2023</option>
                                          <option value='2024'>2024</option>
                                          <option value='2025'>2025</option>
                                                    

                                        </select>
                                    </div>
                                        <div class="form-group">
                                        <h3 >Sales of year</h3>
                                        <div class="form-group">
                                                <h3 id="canvasData" style="visibility:hidden">* No Data Found *</h3>
                                            </div>
                                           <div id="chart-container">
                                              <canvas id="graphCanvas"></canvas>
                                            </div>
                                           
                                        </div>
                
                                </div>
                            </div>
                          </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->

        <script src="./layout/dashboardChart.js"></script>
        <?php
include('./layout/footer.php');
?>
  