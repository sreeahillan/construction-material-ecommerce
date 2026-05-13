<?php
include("dbconnect.php");
session_start();

if(!isset($_SESSION['uid'])){
    header("location:user.php");
    exit();
}

$uid = $_SESSION['uid'];
?>

<!DOCTYPE html>
<html>
<head>
<title>View Purchasing</title>

<style>

/* ===== GOOGLE FONT ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

/* ===== ROOT COLORS ===== */
:root {
    --primary: #FFC107;
    --dark: #212121;
}

/* ===== BODY BACKGROUND ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3jlgdX3m_P53YShCzPmnWZC4YbTpQwsH0Wg&s") no-repeat center center fixed;
    background-size: cover;
    position: relative;
}

/* Overlay */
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

/* ===== NAVBAR ===== */
ul {
    list-style: none;
    margin: 25px auto;
    padding: 10px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;

    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(4px);

    border-radius: 50px;
    width: fit-content;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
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

/* Hide old hero */
#bg1 {
    display: none;
}

/* ===== TABLE (GLASS CARD) ===== */
table {
    width: 90%;
    margin: 40px auto;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    color: #fff;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    font-weight: 600;
    border-bottom: 2px solid var(--primary);
}

table img {
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.4);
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
    p { font-size: 24px; }

    ul {
        flex-direction: column;
        width: 90%;
    }

    table {
        width: 95%;
        font-size: 14px;
    }

    table img {
        width: 70px;
        height: 70px;
    }
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
  <li><a href="userhome.php">User Home</a></li>
  <li><a href="addcart.php">Add Cart</a></li>
  <li><a class="active" href="view.php">View Purchasing</a></li>
  <li><a href="index.php">Logout</a></li>
</ul>

<table>
<tr>
    <th>Id</th>
    <th>Product Image</th>
    <th>Product Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Amount</th>
</tr>

<?php
$qry = mysqli_query($conn,"select * from addcart where uid='$uid'");
while($row=mysqli_fetch_array($qry))
{
    $pid=$row['pid'];
    $qry1=mysqli_query($conn,"select * from product where id='$pid'");
    $row1=mysqli_fetch_assoc($qry1);
?>

<tr>
    <td><?php echo $row['id'];?></td>
    <td><img src="images/<?php echo $row1['img'];?>" width="100" height="100"/></td>
    <td><?php echo $row1['pname'];?></td>
    <td><?php echo $row['price'];?></td>
    <td><?php echo $row['quantity'];?></td>
    <td><?php echo $row['amount'];?></td>
</tr>

<?php } ?>

</table>

<div id="footer">
<strong>© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>