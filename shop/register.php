<?php
include("dbconnect.php");
extract($_POST);
session_start();

$success = false;

if(isset($_POST['btn']))
{
    $qry=mysqli_query($conn,"insert into register(name,gender,age,email,phone,location,address,uname,psw) values('$name','$gender','$age','$email','$phone','$loc','$address','$uname','$psw')");
    if($qry)
    {
        $success = true;
    }
    else
    {
        echo "failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Building Shop</title>

<style>

/* ===== YOUR ORIGINAL CSS (UNCHANGED) ===== */

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

:root {
    --primary: #FFC107;
    --dark: #212121;
    --accent: #FF5722;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3jlgdX3m_P53YShCzPmnWZC4YbTpQwsH0Wg&s") no-repeat center center fixed;
    background-size: cover;
    position: relative;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.3);
    z-index: -1;
}

p {
    color: #fff;
    text-align: center;
    font-size: 36px;
    font-weight: 600;
    letter-spacing: 2px;
    margin-top: 25px;
}

p::after {
    content: "Premium Construction Materials";
    display: block;
    font-size: 13px;
    letter-spacing: 2px;
    margin-top: 6px;
    color: #ddd;
}

p::before {
    content: "";
    width: 70px;
    height: 4px;
    background: var(--primary);
    display: block;
    margin: 10px auto;
    border-radius: 5px;
}

ul {
    list-style: none;
    margin: 25px auto;
    padding: 10px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(4px);
    border-radius: 50px;
    width: fit-content;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

li {
    display: flex;
}

li a {
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-radius: 25px;
    border: 2px solid var(--primary);
    transition: all 0.3s ease;
}

li a:hover {
    background: var(--primary);
    color: #000;
    transform: translateY(-2px);
}

.active {
    background: var(--primary);
    color: #000;
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
}

form {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

table {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    color: #fff;
}

input[type="text"],
input[type="password"],
textarea {
    width: 90%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    margin: 5px 0;
}

input[type="submit"],
input[type="reset"] {
    background: var(--primary);
    border: none;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
    margin-right: 10px;
    font-weight: 600;
}

input[type="submit"]:hover,
input[type="reset"]:hover {
    background: #e6ac00;
}

#footer {
    margin-top: 60px;
    padding: 20px;
    color: white;
    text-align: center;
    font-size: 14px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(4px);
}

/* ===== ONLY NEW CSS ADDED (NO CHANGE TO YOUR DESIGN) ===== */

/* overlay */
.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    top: 0;
    left: 0;
    display: none;
    z-index: 999;
}

/* popup */
.success-box {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    z-index: 1000;
    transition: 0.3s;
}

.success-box.active {
    transform: translate(-50%, -50%) scale(1);
}

.success-box h2 {
    color: green;
}

/* tick */
.tick-circle {
    width: 90px;
    height: 90px;
    background: green;
    border-radius: 50%;
    margin: auto;
    position: relative;
}

.tick {
    position: absolute;
    left: 25px;
    top: 30px;
    width: 20px;
    height: 40px;
    border-right: 5px solid #fff;
    border-bottom: 5px solid #fff;
    transform: rotate(45deg) scale(0);
    animation: tick 0.5s forwards;
}

@keyframes tick {
    to {
        transform: rotate(45deg) scale(1);
    }
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
  <li><a href="index.php">Home Page</a></li>
  <li><a href="admin.php">Admin login</a></li>
  <li><a href="user.php">User Login</a></li>
</ul>

<form method="post">
<table>

<tr><td colspan="2" align="center"><strong>New User Registration</strong></td></tr>

<tr><td>Name</td><td><input name="name" type="text"></td></tr>

<tr><td>Gender</td>
<td>
<input name="gender" type="radio" value="male"> Male
<input name="gender" type="radio" value="female"> Female
</td>
</tr>

<tr><td>Age</td><td><input name="age" type="text"></td></tr>
<tr><td>Email</td><td><input name="email" type="text"></td></tr>
<tr><td>Phone</td><td><input name="phone" type="text"></td></tr>
<tr><td>Location</td><td><input name="loc" type="text"></td></tr>
<tr><td>Address</td><td><textarea name="address"></textarea></td></tr>
<tr><td>User Name</td><td><input name="uname" type="text"></td></tr>
<tr><td>Password</td><td><input name="psw" type="password"></td></tr>

<tr>
<td></td>
<td>
<input name="btn" type="submit" value="Submit">
<input type="reset" value="Reset">
</td>
</tr>

</table>
</form>

<div id="footer">
<strong>© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

<!-- SUCCESS UI -->
<div id="overlay" class="overlay"></div>

<div id="successBox" class="success-box">
    <div class="tick-circle">
        <div class="tick"></div>
    </div>
    <h2>Registration Successful!</h2>
    <p>Welcome to our store</p>
</div>

<script>
function showSuccess(){
    document.getElementById("overlay").style.display="block";
    document.getElementById("successBox").classList.add("active");

    setTimeout(function(){
        window.location="user.php";
    },3000);
}
</script>

<?php if($success){ ?>
<script>
window.onload = function(){
    showSuccess();
}
</script>
<?php } ?>

</body>
</html>