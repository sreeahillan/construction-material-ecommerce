<?php
include("dbconnect.php");
session_start();

if (isset($_POST['btn'])) {
    $uname = $_POST['uname'];
    $password = $_POST['password'];

    // Hardcoded admin login
    if ($uname == "admin" && $password == "11") {
        $_SESSION['admin'] = $uname;
        echo "<script>alert('Welcome to admin home page');</script>";
        header("location: adminhome.php");
        exit();
    } else {
        echo "<script>alert('User Name Password Wrong.....');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Building Shop - Admin Login</title>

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

/* ===== LOGIN FORM (GLASS CARD) ===== */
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
    width: 46%;
}

/* inputs */
input[type="text"],
input[type="password"] {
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
  <li><a href="index.php">Home Page</a></li>
  <li><a class="active" href="admin.php">Admin Login</a></li>
  <li><a href="user.php">User Login</a></li>
</ul>

<form method="post" action="">
<table>
    <tr>
        <td colspan="2" align="center">
            <strong>Admin Login</strong>
        </td>
    </tr>

    <tr>
        <td align="center"><strong>User Name</strong></td>
        <td><input type="text" name="uname" required></td>
    </tr>

    <tr>
        <td align="center"><strong>Password</strong></td>
        <td><input type="password" name="password" required></td>
    </tr>

    <tr>
        <td>&nbsp;</td>
        <td>
            <input type="submit" name="btn" value="Login">
            <input type="reset" value="Cancel">
        </td>
    </tr>
</table>
</form>

<div id="footer">
<strong>© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>