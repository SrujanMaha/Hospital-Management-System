<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Departments | MS Multispeciality Hospital</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    .dept-card{
    overflow:hidden;
    transition:0.3s ease;
}
.dept-card h3{
    color:#0a6ea8;
    margin-bottom:8px;
}


.dept-card img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:0.4s ease;
}

.dept-card:hover img{
    transform:scale(1.08);
}

.dept-card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 28px rgba(0,0,0,0.15);
}
.doctor-card img,
.dept-card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:12px 12px 0 0;
}
.departments h2{
    margin-bottom:10px;
}
.departments p{
    opacity:0.7;
}
.dept-card{
    transition:0.3s ease;
}
.dept-card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}
body{
margin:0;
font-family:Arial, Helvetica, sans-serif;
background:#f4f8fb;
}

/* HEADER */
.header{
background:white;
padding:15px 60px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.header a{
text-decoration:none;
margin-left:25px;
color:#333;
font-weight:600;
}

/* TITLE */
.title{
text-align:center;
padding:50px 20px 10px;
}

.title h1{
color:#0b6fa4;
margin:0;
}

/* GRID 3 / 3 */
.dept-container{
width:85%;
margin:40px auto;
display:grid;
grid-template-columns:repeat(3,1fr); /* EXACTLY 3 PER ROW */
gap:35px;
}

/* CARD */
.card{
background:white;
border-radius:14px;
overflow:hidden;
box-shadow:0 6px 20px rgba(0,0,0,0.08);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 14px 35px rgba(0,0,0,0.15);
}

.card img{
width:100%;
height:190px;
object-fit:cover;
}

.card-body{
padding:22px;
}

.card-body h3{
margin-top:0;
color:#0b6fa4;
}

/* RESPONSIVE (because humans use phones) */
@media(max-width:1000px){
.dept-container{
grid-template-columns:repeat(2,1fr);
}
}

@media(max-width:600px){
.dept-container{
grid-template-columns:1fr;
}
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
<div><strong><B><H1>MS Multispeciality Hospital</H1></B></strong></div>

<div>
<a href="index.php#home">Home</a>
<a href="departments.php">Departments</a>
<a href="doctors.php">Doctors</a>
<a href="index.php#appointment">Appointment</a>
</div>
</div>

<!-- TITLE -->
<div class="title">
<h1>Our Medical Departments</h1>
<p>Advanced healthcare across multiple specialties.</p>
</div>

<!-- GRID -->
<div class="dept-container">

<div class="card">
<img src="./assets/Images/cardiology.jpg">
<div class="card-body">
<h3>Cardiology</h3>
<p>Comprehensive heart care including diagnostics, preventive cardiology and advanced treatments.</p>
</div>
</div>

<div class="card">
<img src="./assets/Images/Orthology.jpg">
<div class="card-body">
<h3>Orthopedics</h3>
<p>Joint replacement, fracture management and sports injury treatment.</p>
</div>
</div>

<div class="card">
<img src="./assets/Images/neurology.jpg">
<div class="card-body">
<h3>Neurology</h3>
<p>Specialized care for brain and nervous system disorders and stroke treatment.</p>
</div>
</div>

<div class="card">
<img src="./assets/Images/Gastroenterology.jpg">
<div class="card-body">
<h3>Gastroenterology</h3>
<p>Expert digestive health services including liver care and advanced endoscopy.</p>
</div>
</div>

<div class="card">
<img src="./assets/Images/Oncology.jpg">
<div class="card-body">
<h3>Oncology</h3>
<p>Patient-focused cancer treatment with chemotherapy planning and support.</p>
</div>
</div>

<div class="card">
<img src="./assets/Images/Urology.jpg">
<div class="card-body">
<h3>Urology</h3>
<p>Advanced treatment for kidney stones, urinary disorders and minimally invasive surgery.</p>
</div>
</div>

</div>

</body>
</html>