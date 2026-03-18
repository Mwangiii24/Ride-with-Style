<?php
    require 'include/db.php';
    require_once 'router.php';
    Router::handle(method: 'GET', path:'', filename: 'index.php');
    Router::handle(method: 'GET', path:'/about', filename: 'about.php');
    Router::handle(method: 'GET', path:'/info', filename: 'car_info.php');
    Router::handle(method: 'GET', path:'/login', filename: 'login.php');
    Router::handle(method: 'GET', path:'/signup', filename: 'signup.php');
    Router::handle(method: 'GET', path:'/service', filename: 'service.php');
    Router::handle(method: 'GET', path:'/error', filename: '404.php');
    Router::handle(method: 'GET', path:'/logout', filename: 'logout.php');

    //admin
    Router::handle(method: 'GET', path:'/admin', filename: 'admin/dashboard/index.php');
    Router::handle(method: 'GET', path:'/admin/form', filename: 'admin/form.php');
    Router::handle(method: 'GET', path:'/admin/dashboard', filename: 'admin/dashboard/index.php');
    Router::handle(method: 'GET', path:'/ridewithstyle/admin/dashboard/charts', filename: 'admin/dashboard/charts.php');
    Router::handle(method: 'GET', path:'/ridewithstyle/admin/dashboard/tables', filename: 'admin/dashboard/tables.php');
    include 'include/header.php';
    include 'include/navbar.php';

    $car_sql = "SELECT * FROM cars ORDER BY created DESC";
    $car_result = mysqli_query($conn, $car_sql);
    $brands = [];
    while ($car = mysqli_fetch_assoc($car_result)) {
        $brands[$car['Brand']][] = $car['Model'];
    }

    

?>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1KlKj1FsGmDdRTZcnDGQbA89LjBS0J4fYPz3Uqdif0InDqqq/qvVX+kDeLbDyv5W" crossorigin="anonymous">
 <style>
    /* Styling for the tick icon */
    #carSubmittedDiv i{
        font-size: 100px;
        color: #e0a800;
        text-align: center;
    }
    #carSubmittedDiv{
        text-align: center;
    }


    .message {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      font-size: 24px;
      color: #e0a800    ;
      text-align: center;
      margin-top: 20px;
    }
  </style>
    <?php
    include 'include/search.php'
    ?>

        <!-- search query -->
        <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <!-- <h1 class="display-4 text-uppercase text-center mb-5"></h1> -->
            <div class="row">
                <!-- start loop  -->
                <?php
                mysqli_data_seek($car_result, 0);
                while ($car = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="rent-item mb-4">
                        <div class="img-cont" style="overflow: hidden; height:300px; width: 300px; display: flex; align-items: center; object-fit: contain; margin-bottom: 5px;">
                        <img class="img-fluid mb-4" src="img/cars/<?=$car['img_url']?>" alt="<?=$car['Brand'] . ' '. $car['Model']?>" width="100%">
                        </div>
                        
                        <h4 class="text-uppercase mb-4"><?=$car['Brand'] . ' '. $car['Model']?></h4>
                        <div class="d-flex justify-content-center mb-4">
                            <div class="px-2">
                                <i class="fa fa-car text-primary mr-1"></i>
                                <span><?=$car['YEAR']?></span>
                            </div>
                            <div class="px-2 border-left border-right">
                                <i class="fa fa-cogs text-primary mr-1"></i>
                                <span style="text-transform: uppercase;"><?=$car['transmission']?></span>
                            </div>
                            <div class="px-2">
                                <i class="fa fa-road text-primary mr-1"></i>
                                <span><?=$car['miles']?> miles</span>
                            </div>
                        </div>
                        <a class="btn btn-primary px-3" href="/ridewithstyle/car_info.php?id=<?=$car['car_id']?>"><?=CURRENCY. number_format($car['price'])?>/Day</a>
                    </div>
                </div>
                <?php
                }?>
                <!-- end loop  -->
            </div>
        </div>
    </div>
    <!-- search query -->


<?php

if (isset($_GET['uploaded'])):?>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6 " id="carSubmittedDiv">
          <i class="fas fa-check-circle"></i>
        <h4 class="message">Car Submitted</h4>
      </div>
    </div>
  </div>
<?php endif;?>

    <!-- Rent A Car Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <h1 class="display-4 text-uppercase text-center mb-5"><?=SITENAME?></h1>
            <div class="row">
                <!-- start loop  -->
                <?php
                mysqli_data_seek($car_result, 0);
                while ($cars = mysqli_fetch_assoc($car_result)) {
                ?>
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="rent-item mb-4">
                        <div class="img-cont" style="overflow: hidden; height:300px; width: 300px; display: flex; align-items: center; object-fit: contain; margin-bottom: 5px;">
                        <img class="img-fluid mb-4" src="img/cars/<?=$cars['img_url']?>" alt="<?=$cars['Brand'] . ' '. $cars['Model']?>" width="100%">
                        </div>
                        
                        <h4 class="text-uppercase mb-4"><?=$cars['Brand'] . ' '. $cars['Model']?></h4>
                        <div class="d-flex justify-content-center mb-4">
                            <div class="px-2">
                                <i class="fa fa-car text-primary mr-1"></i>
                                <span><?=$cars['YEAR']?></span>
                            </div>
                            <div class="px-2 border-left border-right">
                                <i class="fa fa-cogs text-primary mr-1"></i>
                                <span style="text-transform: uppercase;"><?=$cars['transmission']?></span>
                            </div>
                            <div class="px-2">
                                <i class="fa fa-road text-primary mr-1"></i>
                                <span><?=$cars['miles']?> miles</span>
                            </div>
                        </div>
                        <a class="btn btn-primary px-3" href="/ridewithstyle/car_info.php?id=<?=$cars['car_id']?>"><?=CURRENCY. number_format($cars['price'])?>/Day</a>
                    </div>
                </div>
                <?php
                }?>
                <!-- end loop  -->
            </div>
        </div>
    </div>
    <!-- Rent A Car End -->

    <!-- Banner Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row mx-0">
                <div class="col-lg-6 px-0">
                    <div class="px-5 bg-secondary d-flex align-items-center justify-content-between" style="height: 350px;">
                        <img class="img-fluid flex-shrink-0 ml-n5 w-50 mr-4" src="img/banner-left.png" alt="">
                        <div class="text-right">
                            <h3 class="text-uppercase text-light mb-3">Want to rent your car?</h3>
                            <p class="mb-4">You can rent your car. Check out the benefits.  </p>
                            <a class="btn btn-primary py-2 px-4" href="">Start Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 px-0">
                    <div class="px-5 bg-dark d-flex align-items-center justify-content-between" style="height: 350px;">
                        <div class="text-left">
                            <h3 class="text-uppercase text-light mb-3">Looking for a car to rent?</h3>
                            <p class="mb-4">You are in the right place</p>
                            <a class="btn btn-primary py-2 px-4" href="">Start Now</a>
                        </div>
                        <img class="img-fluid flex-shrink-0 mr-n5 w-50 ml-4" src="img/banner-right.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->

    <!-- Contact Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <h1 class="display-4 text-uppercase text-center mb-5">Contact Us</h1>
            <div class="row">
                <div class="col-lg-7 mb-2">
                    
                    <div class="contact-form bg-light mb-4" style="padding: 30px;">
                    <span id="name-error"></span>
                    <br>
                    <p id="all-error"></p>
                        <form method="post" action="include/forms.php" id="contactform">
                            <div class="row">
                                <div class="col-6 form-group">
                                    <input type="text" class="form-control p-4" placeholder="Your Name" required name="name" id="name" onkeyup="validateName()">
                                </div>
                                <div class="col-6 form-group">
                                    <input type="email" class="form-control p-4" placeholder="Your Email" required name="email" id="email1" onkeyup="validateEmail1()">
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea class="form-control py-3 px-4" rows="5" placeholder="Message" required name="message"></textarea>
                            </div>
                            <div>
                                <button class="btn btn-primary py-3 px-5" type="submit" name="contact" id="contactBtn">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5 mb-2">
                    <div class="bg-secondary d-flex flex-column justify-content-center px-5 mb-4" style="height: 435px;">
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-map-marker-alt text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Head Office</h5>
                                <p>Equity Bank plaza, Kasarani, Nairobi</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-map-marker-alt text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Branch Office</h5>
                                <p>Kenyatta Avenue, Thika</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-envelope-open text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Customer Service</h5>
                                <p>customer@ridewithstyle.com</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <i class="fa fa-2x fa-envelope-open text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Return & Refund</h5>
                                <p class="m-0">refund@ridewithstyle.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
    <script>
        function validateEmail1() {
            var email = document.getElementById("email1").value;
            var error = document.getElementById("all-error");
            var nameError = document.getElementById("name-error");
            var subButton = document.getElementById("contactBtn");


            var emailFormat = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

            if (!emailFormat.test(email)) {
                error.innerHTML = "Invalid email format";
                subButton.disabled = true;
            } else {
                error.innerHTML = "";
                subButton.disabled = false;
            }
        }
        function validateName() {
            var nameInput = document.getElementById("name").value;
            var nameRegex = /^[A-Za-z]+(?: [A-Za-z]+)*$/;

            if (!nameRegex.test(nameInput)) {
                nameError.innerHTML = "Use only letters and spaces for your name";
                subButton.disabled = true;
            } else {
                nameError.innerHTML = "";
                subButton.disabled = false;
            }
        }
        document.getElementById("contactform").addEventListener("submit", function(event) {
            validateName();
            validateEmail();
        });
    </script>

<script>
    // Remove the car submitted message after 3 seconds
    setTimeout(function() {
      var carSubmittedDiv = document.getElementById("carSubmittedDiv");
      carSubmittedDiv.parentNode.removeChild(carSubmittedDiv);
    }, 3000);
  </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-XX0JfEGTN+wuoT2wN+CIVJwrNEZvkA6rIOnuUNHMsz5Y6AafWHtVXskF1f3JhLqF" crossorigin="anonymous"></script>
    
<?php
include 'include/footer.php';
?>