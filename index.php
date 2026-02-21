<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MS Multispeciality Hospital</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>

<!-- HEADER -->
<header class="header">
<div class="container header-inner">

<div class="logo">
<img src="./assets/Images/logo.png" alt="Logo">
</div>
<nav class="nav-bar">

<div class="nav-links">
<a href="index.php#home">Home</a>
<a href="departments.php">Departments</a>
<a href="doctors.php">Doctors</a>
<a href="index.php#appointment">Appointment</a>
</div>

<a href="./admin/admin-login.php" class="admin-btn">Admin</a>

</nav>

</div>
</header>

<!-- HERO -->
<section class="hero" id="home">
<div class="container hero-inner">

<div class="hero-text">
<h1>Quality Healthcare<br><span>You Can Trust</span></h1>
<p>
Providing reliable medical services with experienced doctors
and modern facilities.
</p>
<button onclick="location.href='#appointment'">Book Appointment</button>
</div>

<div class="hero-image">
<img src="./assets/Images/girl.webp">
</div>

</div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-us">
<div class="container">
<h2 style="text-align:center;margin-bottom:30px;">Why Choose MS Multispeciality Hospital?</h2>

<div class="stats">
<div><h3>20+</h3><p>Expert Doctors</p></div>
<div><h3>10K+</h3><p>Happy Patients</p></div>
<div><h3>15+</h3><p>Departments</p></div>
<div><h3>24/7</h3><p>Emergency Care</p></div>
</div>

</div>
</section>

<!-- APPOINTMENT -->
<section class="appointment" id="appointment">
<div class="container">
<h2>Book an Appointment</h2>

<form action="submit.php" method="POST">

<input type="text" name="name" placeholder="Patient Name" required>
<input type="tel" name="phone" placeholder="Phone Number" required>

<!-- DOCTOR SELECT -->
<select name="doctor" id="doctor" onchange="autoDepartment()" required>
<option value="">Select Doctor</option>
<option value="Dr. Ananya Rao" data-dept="Cardiology">Dr. Ananya Rao</option>
<option value="Dr. Ramesh Kumar" data-dept="Orthopedics">Dr. Ramesh Kumar</option>
<option value="Dr. Sneha Patel" data-dept="Neurology">Dr. Sneha Patel</option>
<option value="Dr. Vikram Shah" data-dept="Gastroenterology">Dr. Vikram Shah</option>
<option value="Dr. Neha Verma" data-dept="Oncology">Dr. Neha Verma</option>
<option value="Dr. Arjun Mehta" data-dept="Urology">Dr. Arjun Mehta</option>
</select>

<!-- DEPARTMENT SELECT (LOCKED) -->
<select id="department" disabled>
<option value="">Select Department</option>
<option>Cardiology</option>
<option>Orthopedics</option>
<option>Neurology</option>
<option>Gastroenterology</option>
<option>Oncology</option>
<option>Urology</option>
</select>

<!-- Hidden field sent to PHP -->
<input type="hidden" name="department" id="departmentHidden">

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

<input type="date" name="date" required>

<button type="submit" name="submit">Confirm Appointment</button>

</form>
</div>
</section>

<!-- CTA -->
<section class="cta">
<div class="container">
<h2>Need Medical Assistance?</h2>
<p>Book your appointment quickly and easily.</p>
<button onclick="location.href='#appointment'">Book Now</button>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container">
<p>© 2026 MS Multispeciality Hospital. All rights reserved.</p>
</div>
</footer>

<!-- AUTO DEPARTMENT SCRIPT -->
<script>
function autoDepartment(){
const doctor = document.getElementById("doctor");
const department = document.getElementById("department");
const hidden = document.getElementById("departmentHidden");

const dept = doctor.options[doctor.selectedIndex].getAttribute("data-dept");

department.value = dept;
hidden.value = dept;
}
</script>

</body>
</html>