<?php
include("dbconnect.php");
extract($_POST);
session_start();

if(isset($_POST['btn']))
{
    $max_qry = mysqli_query($conn,"select max(id) from product");
    $max_row = mysqli_fetch_array($max_qry); 
    $id=$max_row['max(id)']+1;

    $img=$_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'],"images/".$img);

    $qry=mysqli_query($conn,"insert into product values('$id','$quality','$pname','$usage','$price','$stk','$img')");
    
    if($qry)
    {
        echo "<script>alert('inserted sucessfully')</script>";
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

/* ===== GOOGLE FONT ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

/* ===== ROOT COLORS ===== */
:root {
    --primary: #FFC107;
    --dark: #212121;
    --accent: #FF5722;
}

/* ===== GLOBAL BACKGROUND ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3jlgdX3m_P53YShCzPmnWZC4YbTpQwsH0Wg&s") no-repeat center center fixed;
    background-size: cover;
    position: relative;
}

/* OVERLAY */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.3);
    z-index: -1;
}

/* ===== TITLE ===== */
p {
    color: #fff;
    text-align: center;
    font-size: 36px;
    font-weight: 600;
    letter-spacing: 2px;
    margin-top: 25px;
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

p::after {
    content: "Premium Construction Materials";
    display: block;
    font-size: 13px;
    letter-spacing: 2px;
    margin-top: 6px;
    color: #ddd;
}

/* ===== NAVBAR ===== */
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

/* ===== REMOVE HERO GAP ===== */
#bg1 {
    display: none;
}

/* ===== FORM STYLE (EXACT SAME AS ADMIN) ===== */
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

/* inputs */
input[type="text"],
textarea,
input[type="file"] {
    width: 90%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    margin: 5px 0;
}

/* buttons */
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

/* ===== FOOTER ===== */
#footer {
    margin-top: 60px;
    padding: 20px;
    color: white;
    text-align: center;
    font-size: 14px;

    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(4px);
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {

    p {
        font-size: 24px;
    }

    ul {
        flex-direction: column;
        width: 90%;
    }

    table {
        width: 90%;
    }
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
  <li><a class="active" href="adminhome.php">Admin Home</a></li>
  <li><a href="viewp.php">View Products</a></li>
  <li><a href="viewo.php">View Orders</a></li>
  <li><a href="views.php">Sales Details</a></li>
  <li><a href="viewu.php">User Details</a></li>
  <li><a href="index.php">Logout</a></li>
</ul>

<div id="bg1"></div>

<form method="post" enctype="multipart/form-data">
<table width="36%" border="0" align="center">

<tr>
<td colspan="2" align="center">
<strong style="font-size:18px;">Product Entry</strong>
</td>
</tr>

<tr>
<td>Name</td>
<td><input name="pname" type="text"></td>
</tr>

<tr>
<td>Price</td>
<td><input name="price" type="text"></td>
</tr>

<tr>
<td>Usage</td>
<td><textarea name="usage"></textarea></td>
</tr>

<tr>
<td>Stack</td>
<td><input type="text" name="stk"></td>
</tr>

<tr>
<td>Quality Details</td>
<td><textarea name="quality"></textarea></td>
</tr>

<tr>
<td>Image</td>
<td><input type="file" name="file"></td>
</tr>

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
<strong>©© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>