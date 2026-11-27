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
                                        <div class="table-responsive">
                                            <table id="productShow" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Total Quantity Sold</th>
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

 <script src="./layout/rptCategory.js"></script>
<?php
include('./layout/footer.php');
?>