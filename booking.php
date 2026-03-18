<?php
include 'include/header.php';
include 'include/navbar.php';
require_once 'include/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $date = $_GET['pickup_date'];
    $sql = "SELECT cars.*, 
    -- car_images.img_url, 
    carcategories.CategoryName FROM cars
    -- LEFT JOIN car_images ON cars.car_id = car_images.car_id
    JOIN carcategories ON cars.Category = carcategories.CategoryID
    WHERE cars.car_id = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    $location_sql = "SELECT * FROM pickuplocations";
    $location_result = mysqli_query($conn, $location_sql);
}
?>

<br>
<!-- Page Header Start -->
<div class="container-fluid page-header">
    <h1 class="display-3 text-uppercase text-white mb-3">Car Booking</h1>
    <div class="d-inline-flex text-white">
        <h6 class="text-uppercase m-0"><a class="text-white" href="/ridewithstyle">Home</a></h6>
        <h6 class="text-body m-0 px-3">/</h6>
        <h6 class="text-uppercase text-body m-0">Car Booking</h6>
    </div>
</div>
<!-- Page Header Start -->


<!-- Detail Start -->
<div class="container-fluid pt-5">
    <div class="container pt-5 pb-3">
        <?php
        if (isset($_GET['success']) && $_GET['success'] == "info-saved") { ?>
            <div class="alert alert-success">
                <p>Information saved successfully</p>
            </div>
        <?php }
        ?>
        <script>
            setTimeout(() => {
                document.querySelector('.alert').style.display = 'none';
            }, 3000);
        </script>
        <h1 class="display-4 text-uppercase mb-5"><?= $row['Brand'] . ' ' . $row['Model'] ?></h1>
        <div class="row align-items-center pb-2">
            <div class="col-lg-6 mb-4" style="width: 300px; height: 300px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                <img class="img-fluid" src="img/cars/<?= $row['img_url'] ?>" alt="">
            </div>
            <div class="col-lg-6 mb-4">
                <h4 class="mb-2"><?= CURRENCY . number_format($row['price']) ?>/Day</h4>
                <div class="d-flex mb-3">
                    <h6 class="mr-2">Rating:</h6>
                    <div class="d-flex align-items-center justify-content-center mb-1">
                        <small class="fa fa-star text-primary mr-1"></small>
                        <small class="fa fa-star text-primary mr-1"></small>
                        <small class="fa fa-star text-primary mr-1"></small>
                        <small class="fa fa-star text-primary mr-1"></small>
                        <small class="fa fa-star-half-alt text-primary mr-1"></small>
                        <small>(250)</small>
                    </div>
                </div>
                <p>Tempor erat elitr at rebum at at clita aliquyam consetetur. Diam dolor diam ipsum et, tempor voluptua sit consetetur sit. Aliquyam diam amet diam et eos sadipscing labore. Clita erat ipsum et lorem et sit, sed stet no labore lorem sit. Sanctus clita duo justo et tempor consetetur takimata eirmod, dolores takimata consetetur invidunt</p>
                <div class="d-flex pt-1">
                    <h6>Share on:</h6>
                    <div class="d-inline-flex">
                        <a class="px-2" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="px-2" href=""><i class="fab fa-twitter"></i></a>
                        <a class="px-2" href=""><i class="fab fa-linkedin-in"></i></a>
                        <a class="px-2" href=""><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-n3 mt-lg-0 pb-4">
            <div class="col-md-3 col-6 mb-2">
                <i class="fa fa-car text-primary mr-2"></i>
                <span>Model: <?= $row['YEAR'] ?></span>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <i class="fa fa-cogs text-primary mr-2"></i>
                <span><?= $row['transmission'] ?></span>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <i class="fa fa-road text-primary mr-2"></i>
                <span><?= $row['miles'] ?> miles</span>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <i class="fa fa-eye text-primary mr-2"></i>
                <span><?= $row['CategoryName'] ?></span>
            </div>
        </div>
    </div>
</div>
<!-- Detail End -->


<!-- Car Booking Start -->
<div class="container-fluid pb-5">
    <div class="container">
        <form action="include/forms.php" method="post">
            <div class="row">

                <div class="col-lg-8">
                    <h2 class="mb-4">Personal Detail</h2>
                    <p id="all-error"></p>
                    <div class="mb-5">
                        <div class="row">

                            <div class="col-6 form-group">
                                <input type="text" class="form-control p-4" placeholder="First Name" required id="name" name="firstname" onkeypress="validateInputAlphabet(event)">
                            </div>
                            <div class="col-6 form-group">
                                <input type="text" class="form-control p-4" placeholder="Last Name" required id="name" name="lastname" onkeypress="validateInputAlphabet(event)">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 form-group">
                                <input type="email" class="form-control p-4" placeholder="Your Email" required id="email" name="email" onkeyup="validateEmail();">
                            </div>
                            <div class="col-6 form-group">
                                <input type="tel" class="form-control p-4" placeholder="Mobile Number" required id="phone" name="phone" onkeypress="return checkNumber(event)">
                            </div>
                        </div>
                    </div>
                    <h2 class="mb-4">Booking Detail</h2>
                    <div class="mb-5">
                        <div class="row">
                        <div class="col-6 form-group">
                                <input type="text" class="form-control p-4" placeholder="Number of days to hire" name="days" required onkeypress="return checkNumber(event)" max="10" min="1">
                            </div>
                            <div class="col-6 form-group">
                                <select class="custom-select px-4" style="height: 50px;" required name="location">
                                    <option selected>Pickup Location</option>
                                    <?php
                                    while ($location = mysqli_fetch_assoc($location_result)) {
                                    ?>
                                        <option value="<?= $location['LocationName'] ?>"><?= $location['LocationName'] ?></option>
                                    <?php } ?>

                                </select>
                            </div>
                            <div class="col-6 form-group">
                                <div class="date" id="date2" data-target-input="nearest">
                                    <input type="date" class="form-control p-4 datetimepicker-input" placeholder="Pickup Date" required value="<?= $_GET['pickup_date'] ?>" id="destination" required name="pickup_date">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <textarea class="form-control py-3 px-4" rows="3" placeholder="Special Request" required name="special_request"></textarea>
                        </div>
                    </div>
                    <input type="hidden" name="id" id="" value="<?= $id ?>">
                    <input type="hidden" name="date" value="<?= $date ?>">
                    <button class="btn btn-block btn-primary py-3" type="submit" name="save-info" id="bookBtn">Continue to Checkout <i class="fas fa-money-check"></i></button>
                </div>
        </form>
    </div>
</div>
</div>
</div>
<!-- Car Booking End -->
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

    function validateEmail() {
        var email = document.getElementById("email").value;
        var error = document.getElementById("all-error");
        var subButton = document.getElementById("bookBtn");

        var emailFormat = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

        if (!emailFormat.test(email)) {
            error.innerHTML = "Invalid email format";
            subButton.disabled = true;
        } else {
            error.innerHTML = "";
            subButton.disabled = false;
        }
    }
    document.getElementById("sub    ").addEventListener("submit", function(event) {
        validateEmail();
    });

    function checkNumber(event) {
        var aCode = event.which ? event.which : event.keyCode;
        if (aCode > 31 && (aCode < 48 || aCode > 57)) return false;
        return true;
    }

    function validateInputAlphabet(event) {
        var aCode = event.which ? event.which : event.keyCode;
        if (aCode > 31 && (aCode < 65 || aCode > 90) && (aCode < 97 || aCode > 122)) return false;
        return true;
    }
</script>




<?php
include 'include/footer.php';
?>