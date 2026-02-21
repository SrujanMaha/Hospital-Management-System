<?php include('config.php'); ?>

<section class="appointment" id="appointment">
<div class="container">
<h2>Book an Appointment</h2>

<form action="../submit.php" method="POST">

<input type="text" name="name" placeholder="Patient Name" required>

<input type="tel" name="phone" placeholder="Phone Number" required>

<!-- 🔥 Dynamic Doctor Dropdown -->
<select name="doctor" required>
<option value="">Select Doctor</option>

<?php
$docquery = "SELECT * FROM doctors";
$docresult = mysqli_query($conn,$docquery);

while($doc = mysqli_fetch_assoc($docresult)){
?>
<option value="<?php echo $doc['doctorName']; ?>">
<?php echo $doc['doctorName']; ?>
</option>
<?php } ?>

</select>

<select name="blood" required>
<option value="">Select Blood Group</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>
<option>O+</option>
<option>O-</option>
</select>

<select name="department" required>
<option value="">Select Department</option>
<option>Cardiology</option>
<option>Orthopedics</option>
<option>Neurology</option>
<option>Dermatology</option>
<option>Oncology</option>
<option>Urology</option>
<option>Gastroenterology</option>
</select>

<input type="date" name="date" required>

<button type="submit" name="submit">Confirm Appointment</button>

</form>
</div>
</section>