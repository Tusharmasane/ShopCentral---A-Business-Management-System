<?php
include('./layout/head.php');
?>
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
                            <div  class="row">
                                <div class="card card-rounded">
                                    <div class="card-body">
                                    <div class="form-group">
                                        <label>Year</label>
                                        <select class="form-control" id="yearID" name="year" onchange="salesdata()">
                                            
                                          <option value='2022'>2022</option>
                                          <option value='2023'>2023</option>
                                          <option value='2024'>2024</option>
                                          <option value='2025'>2025</option>
                                                    

                                        </select>
                                    </div>
                                        <div id="nodata">
                                            <h3> * NO DATA FOUND *<h3>
                                        </div>
                                        <div id="gstDATA" class="table-responsive">
                                            <table id="productShow" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Month</th>
                                                        <th>CGST</th>
                                                        <th>SGST</th>
                                                        <th>Total GST</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                
                                                </tr>
                                        
                                                </tbody>
                                    
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

 <script src="./layout/rptGST.js"></script>
<?php
include('./layout/footer.php');
?>