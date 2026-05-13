<?php
ob_start();
session_start();
include("dbconnect.php");
error_reporting(0);

// ===== LOGIN CHECK =====
if(!isset($_SESSION['uid']) || $_SESSION['uid']=="")
{
    header("location:user.php");
    exit();
}

$uid = $_SESSION['uid'];

// ===== ORDER PROCESS =====
if (isset($_POST['btn'])) {

    $gid   = $_POST['gid'];
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    $amount = 0;

    $mq2 = mysqli_query($conn, "select max(orderid) as maxid from addcart");
    $mr2 = mysqli_fetch_array($mq2);
    $order = $mr2['maxid'] + 1;

    for ($i = 0; $i < count($gid); $i++) {

        $amt = $price[$i] * $qty[$i];
        $amount += $amt;

        mysqli_query($conn, "update addcart set 
            price='".$price[$i]."',
            quantity='".$qty[$i]."',
            amount='".$amt."',
            status='1',
            orderid='".$order."'
            where id='".$gid[$i]."'");
    }

    header("location:payment.php?id=".$order);
    exit();
}

// ===== DELETE ITEM =====
if (isset($_GET['act']) && $_GET['act']=="del") {

    $did = $_GET['did'];

    mysqli_query($conn, "delete from addcart where id='".$did."'");

    header("location:addcart.php");
    exit();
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

/* ===== TABLE ===== */
table {
    width: 80%;
    margin: 40px auto;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    color: #fff;
    overflow: hidden;
}

/* HEAD */
th {
    background: rgba(0,0,0,0.6);
    padding: 12px;
}

/* DATA */
td {
    padding: 12px;
    text-align: center;
}

/* INPUT */
input[type=text] {
    width: 60px;
    padding: 8px;
    border-radius: 8px;
    border: none;
    outline: none;
}

/* BUTTON */
input[type=submit] {
    background: var(--primary);
    border: none;
    padding: 10px 25px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
}

input[type=submit]:hover {
    background: #e6ac00;
}

/* LINK */
a {
    color: var(--primary);
    font-weight: 500;
}

a:hover {
    text-decoration: underline;
}

/* FOOTER */
#footer {
    margin-top: 60px;
    padding: 20px;
    color: white;
    text-align: center;

    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(4px);
}

/* MOBILE */
@media (max-width: 768px) {

    p {
        font-size: 24px;
    }

    ul {
        flex-direction: column;
        width: 90%;
    }

    table {
        width: 95%;
    }
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
  <li><a href="userhome.php">User Home</a></li>
  <li><a class="active" href="addcart.php">Addcart</a></li>
  <li><a href="view.php">View Purchasing</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>

<form method="post">

<table>

<tr>
<th>Image</th>
<th>Product Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Action</th>
</tr>

<?php
$q1 = mysqli_query($conn, "select * from addcart where uid='$uid' && status=0");
$num = mysqli_num_rows($q1);

if ($num > 0) {

    while ($r1 = mysqli_fetch_array($q1)) {

        $q3 = mysqli_query($conn, "select * from product where id='".$r1['pid']."'");
        $r3 = mysqli_fetch_array($q3);
?>

<tr>
<td><img src="images/<?php echo $r3['img']; ?>" width="80"></td>
<td><?php echo $r3['pname']; ?></td>
<td><?php echo $r3['price']; ?></td>

<td>
<input type="text" name="qty[]" value="1" required>
<input type="hidden" name="gid[]" value="<?php echo $r1['id']; ?>">
<input type="hidden" name="price[]" value="<?php echo $r3['price']; ?>">
</td>

<td>
<a href="addcart.php?act=del&did=<?php echo $r1['id'];?>"
onclick="return confirm('Remove this item?')">Remove</a>
</td>
</tr>

<?php
    }
?>

<tr>
<td colspan="5">
<input type="submit" name="btn" value="Place Order">
</td>
</tr>

<?php
} else {
    echo "<tr><td colspan='5'>Cart is Empty!</td></tr>";
}
?>

</table>
</form>

<div id="footer">
<strong>© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>