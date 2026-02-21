<?php
session_start();

$error="";

if(isset($_POST['login'])){

    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Simple hardcoded admin
    if($user==="srujan" && $pass==="Srujan@123"){
        $_SESSION['admin']="yes";
        header("Location: admin-dashboard.php");
        exit();
    }else{
        $error="Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login | MS Multispeciality Hospital</title>
<link rel="stylesheet" href="../assets/css/style.css">

<!-- 🔒 Stop browser autofill -->
<meta name="autocomplete" content="off">
</head>

<body>

<section class="login-section">

<div class="login-card">

<h2>Admin Login</h2>
<p class="login-sub">Secure access to MS Multispeciality Hospital dashboard</p>

<form method="POST" class="login-form" autocomplete="off">

<div class="input-group">
<input type="text"
       name="username"
       placeholder="User ID"
       autocomplete="off"
       required>
</div>

<div class="input-group">
<input type="password"
       name="password"
       placeholder="Password"
       autocomplete="new-password"
       required>
</div>

<button type="submit" name="login" class="login-btn">Login</button>

</form>

<p class="login-error"><?php echo $error; ?></p>

</div>

</section>

</body>
</html>