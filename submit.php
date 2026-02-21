<?php
// ==============================
// DATABASE CONNECTION
// ==============================
$conn = new mysqli("localhost","root","","hospital_db");

if($conn->connect_error){
    die("Database connection failed");
}

// ==============================
// GET FORM DATA SAFELY
// ==============================
$name       = $_POST['name'] ?? '';
$phone      = $_POST['phone'] ?? '';
$doctorDept = $_POST['doctor'] ?? '';   // dropdown value
$department = $_POST['department'] ?? '';
$blood      = $_POST['blood'] ?? '';
$date       = isset($_POST['date']) ? date('Y-m-d', strtotime($_POST['date'])) : '';

// ==============================
// CONVERT DEPARTMENT → DOCTOR NAME
// ==============================
$doctorMap = [
    "Cardiology"       => "Dr. Ananya Rao",
    "Orthopedics"      => "Dr. Ramesh Kumar",
    "Neurology"        => "Dr. Sneha Patel",
    "Gastroenterology" => "Dr. Vikram Shah",
    "Oncology"         => "Dr. Neha Verma",
    "Urology"          => "Dr. Arjun Mehta"
];

$doctorName = $doctorMap[$doctorDept] ?? $doctorDept;

// ==============================
// INSERT INTO DATABASE  ⭐ THIS WAS MISSING
// ==============================
$stmt = $conn->prepare("
INSERT INTO appointments
(name, phone, doctor, department, blood, date, status)
VALUES (?, ?, ?, ?, ?, ?, 'Pending')
");

$stmt->bind_param(
"ssssss",
$name,
$phone,
$doctorName,
$department,
$blood,
$date
);

$stmt->execute();

// ==============================
// FORMAT DATE FOR DISPLAY
// ==============================
$formattedDate = $date ? date("d M Y", strtotime($date)) : "";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Appointment Confirmed | MS Multispeciality Hospital</title>
<link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>

<section class="confirmation">
<div class="confirm-box">

<h1>✅ Appointment Booked Successfully</h1>

<p>
Thank you <strong><?php echo htmlspecialchars($name); ?></strong>.
Your appointment has been scheduled successfully.
</p>

<div class="details">

<p><strong>Doctor:</strong> <?php echo htmlspecialchars($doctorName); ?></p>

<p><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></p>

<p><strong>Blood Group:</strong> <?php echo htmlspecialchars($blood); ?></p>

<p><strong>Date:</strong> <?php echo htmlspecialchars($formattedDate); ?></p>

</div>

<a href="index.php" class="btn">← Back to Home</a>

</div>
</section>

</body>
</html>