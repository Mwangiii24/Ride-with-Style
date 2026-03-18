<?php
include 'include/header.php';

if (!isset($_SESSION["user_id"])) {
  header("location: /ridewithstyle/login");
  exit();
}
include 'include/navbar.php';
require  'include/db.php';
$sql = "SELECT * FROM carcategories ORDER BY CategoryName ASC";
$result = mysqli_query($conn, $sql);
?>
<style>
  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  input[type=number] {
    -moz-appearance: textfield;
  }
</style>

<div class="container mt-5">
    <h1 class="mb-4">Enter Car Details</h1>
    <form action="include/forms.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="carMake" class="form-label">Car Image</label>
        <input type="file" class="form-control" id="carImage" name="carImage[]" required accept="image/*" multiple>
      </div>
      <div class="mb-3">
        <label for="carMake" class="form-label">Car Brand</label>
        <input type="text" class="form-control" id="carMake" name="carBrand" required>
      </div>
      <div class="mb-3">
        <label for="carModel" class="form-label">Car Model</label>
        <input type="text" class="form-control" id="carModel" name="carModel" required>
      </div>
      <div class="mb-3">
        <label for="carModel" class="form-label">Car Registration</label>
        <input type="text" class="form-control" id="registration" name="carRegistration" required maxlength="8" minlength="8" pattern="^K[A-Z]{2}\s\d{3}[A-Z]$" title="Please enter a valid car registration number format">
      </div>
      <div class="mb-3">
        <label for="carYear" class="form-label">Car Year</label>
        <select class="form-select form-control" id="carYear" name="carYear" required>
          <?php
            $currentYear = date("Y");
            for ($year = 1999; $year <= $currentYear; $year++) {
              echo "<option value='$year'>$year</option>";
            }
          ?>
        </select>
      </div>
      <div class="mb-3">
        <label for="carModel" class="form-label">Car Transmission</label>
        <select class="form-select form-control" id="carTransmission" name="carTransmission" required>
          <option value='Auto'>Automatic</option>
          <option value="Manual">Manual</option>
        </select>
      </div>
        <div class="mb-3">
            <label for="carModel" class="form-label">Car Category</label>
            <select class="form-select form-control" id="carCategory" name="carCategory" required>
            <?php
                while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".$row['CategoryID']."'>".$row['CategoryName']."</option>";
                }
            ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="miles" class="form-label">Miles</label>
            <input type="number" class="form-control" id="miles" name="miles" required min="0" step="any">
        </div>

        <div class="mb-3">
        <label for="carMake" class="form-label">Price (per day)</label>
        <input type="number" class="form-control" id="carMake" name="carPrice" required min="0" max="50000" maxlength="5" minlength="1" placeholder="0 - 50, 000 (Ksh)">
      </div>
      <div class="mb-3">
        <label for="carDescription" class="form-label">Car Description (use list format)</label>
        <textarea class="form-control" id="carDescription" name="carDescription" rows="5" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary" name="rent">Submit</button>
    </form>
  </div>

<?php
include 'include/footer.php';
?>