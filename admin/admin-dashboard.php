<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin-login.php");
    exit();
}

$conn = new mysqli("localhost","root","","hospital_db");

/* ===============================
   DOCTOR NAME FIX MAP
================================*/
$doctorMap = [
    "Cardiology"       => "Dr. Ananya Rao",
    "Orthopedics"      => "Dr. Ramesh Kumar",
    "Neurology"        => "Dr. Sneha Patel",
    "Gastroenterology" => "Dr. Vikram Shah",
    "Oncology"         => "Dr. Neha Verma",
    "Urology"          => "Dr. Arjun Mehta"
];

/* ===============================
   DELETE
================================*/
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM appointments WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit();
}

/* ===============================
   UPDATE STATUS
================================*/
if(isset($_GET['status'])){
    $id = intval($_GET['id']);
    $status = $conn->real_escape_string($_GET['status']);
    $conn->query("UPDATE appointments SET status='$status' WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit();
}

/* ===============================
   SEARCH + PAGINATION
================================*/
$limit = 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page-1) * $limit;

$search = $_GET['search'] ?? '';
$where = "";

if(!empty($search)){
    $s = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$s%' 
              OR doctor LIKE '%$s%' 
              OR department LIKE '%$s%'";
}

/* ===============================
   TOTAL COUNT
================================*/
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM appointments $where");
$totalRow   = $totalQuery->fetch_assoc();
$totalRows  = $totalRow['total'];
$totalPages = ceil($totalRows / $limit);

/* ===============================
   DASHBOARD STATS
================================*/
$stats = $conn->query("
SELECT 
COUNT(*) total,
SUM(status='Pending') pending,
SUM(status='Confirmed') confirmed,
SUM(status='Cancelled') cancelled
FROM appointments
")->fetch_assoc();

/* ===============================
   FETCH DATA
================================*/
$sql = "SELECT * FROM appointments 
        $where 
        ORDER BY id DESC 
        LIMIT $start,$limit";

$result = $conn->query($sql);
$today = date("Y-m-d");

/* SERIAL NUMBER START */
$sn = $start + 1;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | MS Hospital</title>
<link rel="stylesheet" href="../assets/css/style.css">

<style>
.admin-box{
width:95%;
max-width:1100px;
margin:80px auto;
background:white;
padding:40px;
border-radius:14px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
text-align:center;
overflow-x:auto;   /* ✅ FIX: prevents box stretching */
}

.stats{
display:flex;
justify-content:center;
gap:20px;
margin-bottom:20px;
flex-wrap:wrap;    /* ✅ keeps stats aligned nicely */
}

.stat-card{
background:#eaf6ff;
padding:15px 25px;
border-radius:10px;
font-weight:600;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
table-layout:auto;   /* ✅ allows proper column sizing */
}

th{
background:#1aa3b8;
color:white;
padding:12px;
white-space:nowrap;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
white-space:nowrap;
}

.today{
background:#e8fff0;
font-weight:600;
}

.delete-btn{
background:#e63946;
color:white;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
margin-left:5px;
}

.edit-btn{
background:#ffb703;
color:black;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
}

.status-btn{
background:#0077b6;
color:white;
padding:5px 10px;
border-radius:5px;
text-decoration:none;
font-size:12px;
margin:2px;
display:inline-block;
}

.search-box input{
padding:10px;
width:220px;
border:1px solid #ccc;
border-radius:6px;
}

.pagination a{
margin:5px;
padding:6px 12px;
background:#0077b6;
color:white;
text-decoration:none;
border-radius:5px;
}

.logout-btn{
margin-top:25px;
display:inline-block;
background:#0077b6;
color:white;
padding:12px 30px;
border-radius:6px;
text-decoration:none;
}
</style>
</head>

<body>

<section class="confirmation">
<div class="admin-box">

<h2>📋 Appointment List</h2>

<div class="stats">
<div class="stat-card">Total: <?php echo $stats['total']; ?></div>
<div class="stat-card">Pending: <?php echo $stats['pending']; ?></div>
<div class="stat-card">Confirmed: <?php echo $stats['confirmed']; ?></div>
<div class="stat-card">Cancelled: <?php echo $stats['cancelled']; ?></div>
</div>

<form method="GET" class="search-box">
<input type="text" name="search" placeholder="Search name / doctor..."
value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>

<table>
<tr>
<th>S.No</th>
<th>Name</th>
<th>Phone</th>
<th>Doctor</th>
<th>Department</th>
<th>Blood</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ 

$isToday = ($row['date'] == $today) ? "today" : "";

$doctorName = $doctorMap[$row['doctor']] 
              ?? $doctorMap[$row['department']] 
              ?? $row['doctor'];
?>

<tr class="<?php echo $isToday; ?>">
<td><?php echo $sn++; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td><?php echo htmlspecialchars($doctorName); ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td><?php echo htmlspecialchars($row['blood']); ?></td>
<td><?php echo date("d M Y", strtotime($row['date'])); ?></td>

<td>
<b><?php echo $row['status']; ?></b><br>
<a class="status-btn" href="?id=<?php echo $row['id']; ?>&status=Confirmed">Confirm</a>
<a class="status-btn" href="?id=<?php echo $row['id']; ?>&status=Cancelled">Cancel</a>
</td>

<td>
<a class="edit-btn" href="appointments.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="delete-btn"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this appointment?')">
Delete
</a>
</td>
</tr>

<?php } ?>
</table>

<?php if($totalPages>1){ ?>
<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++){ ?>
<a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
<?php echo $i; ?>
</a>
<?php } ?>
</div>
<?php } ?>

<a href="./admin-logout.php" class="logout-btn">Logout</a>

</div>
</section>

</body>
</html>