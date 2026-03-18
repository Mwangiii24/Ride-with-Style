<?php
require_once 'include/db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT cars.*, car_images.img_url, carcategories.CategoryName 
            FROM cars
            LEFT JOIN car_images ON cars.car_id = car_images.car_id
            JOIN carcategories ON cars.Category = carcategories.CategoryID
            WHERE cars.car_id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        header('Location: /ridewithstyle');
        exit();
    }
} else {
    header('Location: /ridewithstyle');
    exit();
}
include 'include/header.php';
include 'include/navbar.php';



?>


    <br>


    <!-- Page Header Start -->
    <div class="container-fluid page-header">
        <h1 class="display-3 text-uppercase text-white mb-3"><?=$row['Brand'] . ' ' . $row['Model']?></h1>
        <div class="d-inline-flex text-white">
            <h6 class="text-uppercase m-0"><a class="text-white" href="/ridewithstyle">Home</a></h6>
            <h6 class="text-body m-0 px-3">/</h6>
            <h6 class="text-uppercase text-body m-0"><?=$row['Brand'] . ' ' . $row['Model']?></h6>
        </div>
    </div>
    <!-- Page Header Start -->

    <!-- Detail Start -->
 

    <div class="container-fluid pt-5">
        <div class="container pt-5">
            <div class="row">
                <div class="col-lg-8 mb-5">
                    <h1 class="display-4 text-uppercase mb-5"><?=$row['Brand'] . ' ' . $row['Model']?></h1>
                    <?php
                    $images = "SELECT * FROM car_images WHERE car_id = '$id'";
                    $result_images = mysqli_query($conn, $images);?>
                    <div class="row mx-n2 mb-3">
                    <div style="display: flex; justify-content: space-between; gap: 1rem;"> 
                    <?php
                    
                        while($img = mysqli_fetch_assoc($result_images)){?>
                        
                        <div class="img-fluid mb-4" style="overflow: hidden; height:200px; width: 300px; display: flex; align-items: center; object-fit: contain; margin-bottom: 5px; gap: 1rem;">
                            <img class=" w-100" src="img/cars/<?=$img['img_url']?>" alt="car images" >
                        </div>
                        
                        <?php }?>
                        </div>
                        


                    </div>
                    <p><?=$row['Description']?></p>
                    <div class="row pt-2">
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-car text-primary mr-2"></i>
                            <span>Model: <?=$row['YEAR']?></span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-cogs text-primary mr-2"></i>
                            <span><?=$row['transmission']?></span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-road text-primary mr-2"></i>
                            <span><?=$row['miles']?> miles</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-eye text-primary mr-2"></i>
                            <span><?=$row['CategoryName']?></span>
                        </div>
                    </div>
               </div>

                <div class="col-lg-4 mb-5">
                    <div class="bg-secondary p-5">
                        <h3 class="text-primary text-center mb-4">Check Availability</h3>
                        <form action="include/forms.php" method="post">
                        <input type="hidden" value="<?=$row['car_id']?>" name="car_id">
                        <div class="form-group">
                            <div class="date" id="date1" data-target-input="nearest">
                                
                                <input type="date" class="form-control p-4 datetimepicker-input" placeholder="Pickup Date"
                                     id="destination" required name="pickup_date"/>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <button class="btn btn-primary btn-block" type="submit" style="height: 50px;" name="check">Check Now</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail End -->


    <?php

    $related = "SELECT * FROM cars WHERE car_id != '$id' AND Brand = '$row[Brand]'";
    $result_related = mysqli_query($conn, $related);?>
    <!-- Related Car Start -->
    <div class="container-fluid pb-5">
        <div class="container pb-5">
            <h2 class="mb-4">Related Cars</h2>
            <div class="owl-carousel related-carousel position-relative" style="padding: 0 30px;">
            <!-- start loop  -->
            <?php
            while($related = mysqli_fetch_assoc($result_related)){?>
                <div class="rent-item">
                <div class="img-cont" style="overflow: hidden; height:300px; width: 300px; display: flex; align-items: center; object-fit: contain; margin-bottom: 5px;">
                    <img class="img-fluid mb-4" src="img/cars/<?=$related['img_url']?>" alt="<?=$related['Brand'] . ' ' . $related['Model']?>">
                </div>
                    <h4 class="text-uppercase mb-4"><?=$related['Brand'] . ' ' . $related['Model']?></h4>
                    <div class="d-flex justify-content-center mb-4">
                        <div class="px-2">
                            <i class="fa fa-car text-primary mr-1"></i>
                            <span><?=$related['YEAR']?></span>
                        </div>
                        <div class="px-2 border-left border-right">
                            <i class="fa fa-cogs text-primary mr-1"></i>
                            <span><?=$related['transmission']?></span>
                        </div>
                        <div class="px-2">
                            <i class="fa fa-road text-primary mr-1"></i>
                            <span><?=$related['miles']?> miles</span>
                        </div>
                    </div>
                    <a class="btn btn-primary px-3" href="/ridewithstyle/car_info.php?id=<?=$related['car_id']?>"><?=CURRENCY . number_format($related['price'])?>/Day</a>
                </div>
                <?php }?>
                <!-- end loop  -->
            </div>
        </div>
    </div>
    <!-- Related Car End -->
<script>
     // Get today's date
     var today = new Date().toISOString().split('T')[0];

// Set the minimum date to today
document.getElementById('destination').min = today;

// Calculate the maximum date (30 days from today)
var maxDate = new Date();
maxDate.setDate(maxDate.getDate() + 30);
var maxDateString = maxDate.toISOString().split('T')[0];

// Set the maximum date
document.getElementById('destination').max = maxDateString;
</script>

<?php
include 'include/footer.php';
?>