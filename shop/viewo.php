<?php
include("dbconnect.php");
extract($_POST);
session_start();
error_reporting(0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Building Shop - Orders</title>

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
    flex-wrap: wrap;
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

/* ===== TABLE (GLASS EFFECT) ===== */
table {
    width: 98%;
    margin: auto;
    border-collapse: collapse;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    color: #fff;
}

th, td {
    padding: 10px;
    border: 1px solid rgba(255,255,255,0.3);
    text-align: center;
}

tr:hover {
    background: rgba(255,255,255,0.1);
}

/* Action link style */
table a {
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
}

table a:hover {
    color: #fff;
    text-decoration: underline;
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
  <li><a href="adminhome.php">Admin Home</a></li>
  <li><a href="viewp.php">View Products</a></li>
  <li><a class="active" href="viewo.php">View Orders</a></li>
  <li><a href="views.php">Sales Details</a></li>
  <li><a href="viewu.php">User Details</a></li>
  <li><a href="index.php">Logout</a></li>
</ul>

<table>
<tr>
    <th>Id</th>
    <th>Product Name</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Amount</th>
    <th>Customer Name</th>
    <th>Contact No</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php
$qry = mysqli_query($conn,"SELECT * FROM addcart WHERE status='1'");
while($row = mysqli_fetch_array($qry)) {
    $pid = $row['pid'];
    $uid = $row['uid'];
    $qry1 = mysqli_query($conn,"SELECT * FROM product WHERE id='$pid'");
    $row1 = mysqli_fetch_assoc($qry1);
    $qry2 = mysqli_query($conn,"SELECT * FROM register WHERE id='$uid'");
    $row2 = mysqli_fetch_assoc($qry2);
?>
<tr>
    <td><?php echo $row['id'];?></td>
    <td><?php echo $row1['pname'];?></td>
    <td><?php echo $row['quantity'];?></td>
    <td><?php echo $row['price'];?></td>
    <td><?php echo $row['amount'];?></td>
    <td><?php echo $row2['name'];?></td>
    <td><?php echo $row2['phone'];?></td>
    <td><?php echo $row2['address'];?></td>
    <td><a href="viewo.php?act=add&oid=<?php echo $row['id'];?>">Delivery</a></td>
</tr>
<?php } ?>

</table>

<?php
if($_REQUEST["act"] == 'add') {
    $oid = $_REQUEST['oid'];
    mysqli_query($conn,"UPDATE addcart SET status='2' WHERE id='$oid'");
    echo "<p style='text-align:center;color:white;'>Updated Successfully</p>";
}
?>

<div id="footer">© 2026 Building Construction Store | Trusted by Professionals</div>

</body>
</html>