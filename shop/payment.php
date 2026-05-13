<?php
include("dbconnect.php");
session_start();
error_reporting(0);

$uid = $_SESSION['uid'];
$id  = $_REQUEST['id'];

// ===== TOTAL AMOUNT =====
$sql1 = mysqli_query($conn,"select sum(amount) as total from addcart where orderid='$id'");
$row2 = mysqli_fetch_array($sql1);
$k = $row2['total'];

// ===== PAYMENT =====
if(isset($_POST['btn']))
{
    echo "<script>alert('Amount Transfer Successful');</script>";
    echo "<script>window.location='userhome.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<style>

/* ===== GOOGLE FONT ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

/* ===== ROOT ===== */
:root {
    --primary: #FFC107;
}

/* ===== BODY ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3jlgdX3m_P53YShCzPmnWZC4YbTpQwsH0Wg&s") no-repeat center center fixed;
    background-size: cover;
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
    margin-top: 25px;
}

p::after {
    content: "Secure Payment Gateway";
    display: block;
    font-size: 13px;
    color: #ddd;
}

p::before {
    content: "";
    width: 70px;
    height: 4px;
    background: var(--primary);
    display: block;
    margin: 10px auto;
}

/* ===== NAVBAR ===== */
ul {
    list-style: none;
    margin: 25px auto;
    padding: 10px 20px;
    display: flex;
    justify-content: center;
    gap: 15px;

    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(4px);
    border-radius: 50px;
}

li a {
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    border: 2px solid var(--primary);
    border-radius: 25px;
}

li a:hover {
    background: var(--primary);
    color: #000;
}

.active {
    background: var(--primary);
    color: #000;
}

/* ===== PAYMENT CARD ===== */
.card {
    width: 400px;
    margin: 50px auto;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    padding: 30px;
    border-radius: 15px;
    color: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
}

/* ===== TABLE ===== */
table {
    width: 100%;
}

td {
    padding: 10px;
}

/* ===== INPUT ===== */
input[type=text],
input[type=password] {
    width: 95%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
}

/* ===== BUTTON ===== */
input[type=submit] {
    width: 100%;
    padding: 12px;
    background: var(--primary);
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
}

input[type=submit]:hover {
    background: #e6ac00;
}

/* ===== AMOUNT ===== */
.amount {
    font-size: 22px;
    font-weight: bold;
    color: var(--primary);
}

/* ===== FOOTER ===== */
#footer {
    margin-top: 60px;
    padding: 20px;
    text-align: center;
    color: #fff;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(4px);
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
  <li><a href="userhome.php">User Home</a></li>
  <li><a href="addcart.php">Addcart</a></li>
  <li><a href="view.php">View Purchasing</a></li>
  <li><a href="index.php">Logout</a></li>
</ul>

<div class="card">

<form method="post">

<table>

<tr>
<td colspan="2" align="center"><strong>Payment Details</strong></td>
</tr>

<tr>
<td>Total Amount</td>
<td class="amount">₹ <?php echo $k; ?></td>
</tr>

<tr>
<td>Card Number</td>
<td><input type="text" name="cno" required></td>
</tr>

<tr>
<td>CVV</td>
<td><input type="password" name="cvv" required></td>
</tr>

<tr>
<td>Card Holder</td>
<td><input type="text" name="cname" required></td>
</tr>

<tr>
<td colspan="2">
<input type="submit" name="btn" value="Pay Now">
</td>
</tr>

</table>

</form>

</div>

<div id="footer">
<strong>© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>