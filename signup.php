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
        <form action="include/forms.php" method="post" id="signupForm">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-4">Sign Up</h2>
            <p id="all-error-signup"></p>
            <div class="mb-5">
                <div class="row">
                    <div class="col-6 form-group">
                        <input type="text" class="form-control p-4" placeholder="First Name" required id="firstname" name="firstname">
                    </div>
                    <div class="col-6 form-group">
                        <input type="text" class="form-control p-4" placeholder="Second Name" required id="secondname" name="secondname">
                    </div>
                    <div class="col-6 form-group">
                        <input type="email" class="form-control p-4" placeholder="Enter Email" required id="email-signup" name="email" onkeyup="validateEmailSignup()">
                    </div>
                    <div class="col-6 form-group">
                        <input type="password" class="form-control p-4" placeholder="Enter Password" required id="password1" name="password1">
                    </div>
                    <div class="col-6 form-group">
                        <button type="submit" class="btn btn-block btn-primary py-3" name="signup" id="signupBtn">Signup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

            </div>
        </div>
    </div>
    <script>
        function validateEmailSignup() {
            var email = document.getElementById("email-signup").value;
            var signuperror = document.getElementById("all-error-signup");
            var signupButton = document.getElementById("signupBtn");

            var emailFormat = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

            if (!emailFormat.test(email)) {
                signuperror.innerHTML = "Invalid email format";
                signupButton .disabled = true;
            } else {
                signuperror.innerHTML = "";
                signupButton .disabled = false;
            }
        }
        document.getElementById("signupForm").addEventListener("submit", function(event) {
            validateEmailSignup();
        });
    </script>
<?php
include 'include/footer.php';
?>