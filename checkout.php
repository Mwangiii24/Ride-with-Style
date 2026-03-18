<?php
include 'include/header.php';

if (isset($_GET['id'])) {
    $car_id = $_GET['id'];
    $token = $_GET['token'];
    $user_email = base64_decode($token);

    // get address info
    $address_sql = "SELECT * FROM booking_info WHERE email = '$user_email'";
    $address_result = mysqli_query($conn, $address_sql);
    $address_row = mysqli_fetch_assoc($address_result);

    // get car info
    $sql = "SELECT cars.*, carcategories.CategoryName FROM cars
    JOIN carcategories ON cars.Category = carcategories.CategoryID
    WHERE cars.car_id = '$car_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
} else {
    header('Location: /ridewithstyle');
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/5.3.45/css/materialdesignicons.css" integrity="sha256-NAxhqDvtY0l4xn+YVa6WjAcmd94NNfttjNsDmNatFVc=" crossorigin="anonymous" />
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="css/checkout.css">



<div class="container">
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <?php
                    if (isset($_GET['success']) && $_GET['success'] == "info-saved") { ?>
                        <div class="alert alert-success">
                            <p>Information saved successfully <i class="far fa-check-circle"></i></p>
                        </div>
                    <?php }
                    ?>
                    <script>
                        setTimeout(() => {
                            document.querySelector('.alert').style.display = 'none';
                        }, 3000);
                    </script>
                    <ol class="activity-checkout mb-0 px-4 mt-3">
                        <li class="checkout-item">
                            <div class="avatar checkout-icon p-1">
                                <div class="avatar-title rounded-circle bg-primary">
                                    <i class="bx bxs-truck text-white font-size-20"></i>
                                </div>
                            </div>
                            <div class="feed-item-list">
                                <div>
                                    <h5 class="font-size-16 mb-1">Shipping Info</h5>
                                    <p class="text-muted text-truncate mb-4">Choose one</p>
                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-lg-4 col-sm-6">
                                                <div data-bs-toggle="collapse">
                                                    <label class="card-radio-label mb-0">
                                                        <input type="radio" name="address" id="info-address1" class="card-radio-input" checked="">
                                                        <div class="card-radio text-truncate p-3">
                                                            <span class="fs-14 mb-4 d-block">Address 1</span>
                                                            <span class="fs-14 mb-2 d-block"><?= $address_row['firstname'] . " " .  $address_row['lastname'] ?></span>
                                                            <span class="text-muted fw-normal text-wrap mb-1 d-block"><?= $address_row['pickup'] ?></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="checkout-item">
                            <div class="avatar checkout-icon p-1">
                                <div class="avatar-title rounded-circle bg-primary">
                                    <i class="bx bxs-wallet-alt text-white font-size-20"></i>
                                </div>
                            </div>
                            <div class="feed-item-list">
                                <div>
                                    <h5 class="font-size-16 mb-1">Payment Info</h5>
                                    <p class="text-muted text-truncate mb-4">Available Payment Methods</p>
                                </div>
                                <div>
                                    <h5 class="font-size-14 mb-3">Mpesa : <i class="fas fa-shopping-cart"></i><span text-secondary> <?= CURRENCY . number_format($row['price'] * $address_row['days']) ?></span></h5>
                                    <div class="row">
                                        <div class=" col-sm-6">
                                            <div data-bs-toggle="collapse">
                                                <form action="app/mpesa/stk_push.php" method="post" id="payForm">
                                                    <div class="form-group">
                                                        <label for="">Phone number</label>
                                                        <input type="tel" class="form-control" placeholder="Enter your phone number" required value="<?= '254' . $address_row['mobile_number'] ?>" name="phone" onkeypress="return checkNumber(event)">
                                                        <input type="hidden" value="<?= $row['price'] * $address_row['days'] ?>" name="amount" required>
                                                        <input type="hidden" name="account" value="<?= $address_row['firstname'] . " " . $address_row['lastname'] ?>">
                                                        <input type="hidden" name="email" value="<?=$address_row['email']?>">
                                                        <input type="hidden" name="car_id" value="<?=$car_id?>">
                                                    </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>

            <div class="row my-4">
                <div class="col">
                    <a href="/ridewithstyle" class="btn btn-link text-muted">
                        <i class="mdi mdi-arrow-left me-1"></i> Back </a>
                </div> <!-- end col -->
                <div class="col">
                    <div class="text-end mt-2 mt-sm-0">
                        <button type="submit" class="btn btn-success" id="proceed" name="pay">
                            <i class="mdi mdi-cart-outline me-1"></i> Procced </button>
                    </div>
                    </form>
                </div> <!-- end col -->
            </div> <!-- end row-->
        </div>
        <div class="col-xl-4">
            <div class="card checkout-order-summary">
                <div class="card-body">
                    <div class="p-3 bg-light mb-3">
                        <h5 class="font-size-16 mb-0">Order Summary</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-centered mb-0 table-nowrap">
                            <thead>
                                <tr>
                                    <th class="border-top-0" style="width: 110px;" scope="col">Car</th>
                                    <th class="border-top-0" scope="col">Car Desc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row"><img src="img/cars/<?= $row['img_url'] ?>" alt="car-img" title="product-img" class="avatar-lg rounded"></th>
                                    <td>
                                        <h5 class="font-size-16 text-truncate"><a href="#" class="text-dark"><?= $row['Brand'] . ' ' . $row['Model'] ?></a></h5>
                                        <p class="text-muted mb-0 mt-1"><?= CURRENCY . number_format($row['price']) ?> x <?= $address_row['days'] ?> days</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h5 class="font-size-14 m-0">Sub Total :</h5>
                                    </td>
                                    <td>
                                        <?= CURRENCY . number_format($row['price'] * $address_row['days']) ?>
                                    </td>
                                </tr>

                                <tr class="bg-info text-white">
                                    <td>
                                        <h5 class="font-size-14 m-0 text-white">Total:</h5>
                                    </td>
                                    <td>
                                        <?= CURRENCY . number_format($row['price'] * $address_row['days']) ?>

                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->

</div>


<script>
    function checkNumber(event) {
        var aCode = event.which ? event.which : event.keyCode;
        if (aCode > 31 && (aCode < 48 || aCode > 57)) return false;
        return true;
    }
</script>
<?php

include 'include/footer.php';
?>