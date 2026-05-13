<?php
include("dbconnect.php");
session_start();
error_reporting(0);

$uid = $_SESSION['uid'];

// ===== ADD TO CART =====
if ($_REQUEST['act'] == "add") {

    $pid = $_REQUEST['id'];

    $mq = mysqli_query($conn, "select max(id) as maxid from addcart");
    $mr = mysqli_fetch_array($mq);
    $id = $mr['maxid'] + 1;

    mysqli_query($conn, "insert into addcart(id,uid,orderid,pid,price,quantity,amount,status)
    values('$id','$uid','0','$pid','0','0','0','0')");

    echo "<script>alert('Product added to cart');</script>";
    echo "<script>window.location='userhome.php';</script>";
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

/* ===== BODY ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3jlgdX3m_P53YShCzPmnWZC4YbTpQwsH0Wg&s") no-repeat center center fixed;
    background-size: cover;
}

/* ===== OVERLAY ===== */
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
    transition: 0.3s;
}

li a:hover {
    background: var(--primary);
    color: #000;
}

.active {
    background: var(--primary);
    color: #000;
}

/* ===== PRODUCT CARD ===== */
.container {
    width: 90%;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap: 25px;
    margin-top: 40px;
}

.card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    color: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
}

.card img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
}

.card h3 {
    margin: 10px 0;
}

.card p {
    font-size: 14px;
    margin: 5px 0;
}

/* ===== BUTTON ===== */
.btn {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    background: var(--primary);
    color: #000;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
}

.btn:hover {
    background: #e6ac00;
}

/* ===== FOOTER ===== */
#footer {
    margin-top: 60px;
    padding: 20px;
    color: white;
    text-align: center;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(4px);
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {
    .container {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
  <li><a class="active" href="userhome.php">User Home</a></li>
  <li><a href="addcart.php">Addcart</a></li>
  <li><a href="view.php">View Purchasing</a></li>
  <li><a href="index.php">Logout</a></li>
</ul>

<div class="container">

<?php
$qry = mysqli_query($conn, "select * from product");

while ($row = mysqli_fetch_array($qry)) {
?>

<div class="card">

<img src="images/<?php echo $row['img']; ?>">

<h3><?php echo $row['pname']; ?></h3>

<p>Price: ₹<?php echo $row['price']; ?></p>
<p>Quantity: <?php echo $row['quantity']; ?></p>
<p>Stock: <?php echo $row['stack']; ?></p>

<a href="userhome.php?act=add&id=<?php echo $row['id']; ?>" class="btn">Add to Cart</a>

</div>

<?php } ?>

</div>

<div id="footer">
<strong>©© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>