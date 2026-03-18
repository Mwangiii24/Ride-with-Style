<?php

include 'include/header.php';


if (isset($_SESSION['user_id']) || isset($_SESSION["admin"])) {
    header('location: index.php');
    exit();
}
include 'include/navbar.php';
?>
<br>
<div class="container-fluid pb-5">
        <div class="container">
        <form action="include/forms.php" method="post" id="login">
            <div class="row">
            
                <div class="col-lg-8">
                    <h2 class="mb-4">Login</h2>
                    <p id="all-error-login"><?php
                        if (isset($_GET['error']) && $_GET['error'] == "email"){
                            echo "User with the email does not exist";
                        }elseif (isset($_GET['error']) && $_GET['error'] == "password"){
                            echo "Invalid password";
                        }elseif (isset($_GET['success']) && $_GET['success'] == "registered"){
                            echo "Registration successful. You can now Login";
                        }
                    ?></p>
                    <div class="mb-5">
                        <div class="row">
                            <div class="col-6 form-group">
                                <input type="email" class="form-control p-4" placeholder="Enter Email" required id="email-login" name="email" onkeyup="validateEmailLogin()">
                            </div>
                            <div class="col-6 form-group">
                                <input type="password" class="form-control p-4" placeholder="Enter Password" required id="password" name="password1">
                            </div>
                            <div class="col-6 form-group">
                                <button type="submit" class="btn btn-block btn-primary py-3" name="login" id="loginBtn">Login</button>
                            </div>
                            
                        </div>
                    </div>
                </div>
                </form>
                
            </div>
        </div>
    </div>
    <script>
        function validateEmailLogin() {
            var email = document.getElementById("email-login").value;
            var loginerror = document.getElementById("all-error-login");
            var loginButton = document.getElementById("loginBtn");

            var emailFormat = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

            if (!emailFormat.test(email)) {
                loginerror.innerHTML = "Invalid email format";
                loginButton.disabled = true;
            } else {
                loginerror.innerHTML = "";
                loginButton.disabled = false;
            }
        }
        document.getElementById("login").addEventListener("submit", function(event) {
            validateEmailLogin();
        });
    </script>
<?php
include 'include/footer.php';
?>