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

/* ===== GLOBAL ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3jlgdX3m_P53YShCzPmnWZC4YbTpQwsH0Wg&s") no-repeat center center fixed;
    background-size: cover;
    position: relative;
    color: white;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.3);
    backdrop-filter: blur(2px);
    z-index: -1;
}

/* ===== TITLE ===== */
p:first-of-type {
    text-align: center;
    font-size: 36px;
    font-weight: 600;
    margin-top: 25px;
}

p:first-of-type::after {
    content: "Premium Construction Materials";
    display: block;
    font-size: 13px;
    color: #ddd;
    margin-top: 5px;
    letter-spacing: 2px;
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
    width: fit-content;
}

li a {
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 25px;
    border: 2px solid var(--primary);
    transition: 0.3s;
}

li a:hover, .active {
    background: var(--primary);
    color: black;
}

/* ===== SECTION COMMON ===== */
.section {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
    padding: 35px;
    border-radius: 15px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* ===== SECTION HEADINGS ===== */
.section h2 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}

/* ===== GRID ===== */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 20px;
}

/* ===== CARD ===== */
.card {
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    background: rgba(0,0,0,0.4);
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-8px);
    background: rgba(0,0,0,0.6);
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);
}

.card h2 {
    font-size: 30px;
    margin-bottom: 10px;
}

/* ===== STATS ===== */
.stats {
    display: flex;
    justify-content: space-around;
    text-align: center;
    flex-wrap: wrap;
    gap: 20px;
}

.stat h1 {
    font-size: 40px;
    color: var(--primary);
    margin-bottom: 5px;
}

/* ===== FOOTER ===== */
#footer {
    padding: 20px;
    text-align: center;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(5px);
    margin-top: 40px;
}

/* ===== MOBILE ===== */
@media(max-width:768px){
    ul { flex-direction: column; }
    .stats { flex-direction: column; }
}

</style>
</head>

<body>

<p>Building Construction Shopping Site</p>

<ul>
    <li><a class="active" href="index.php">Home</a></li>
    <li><a href="admin.php">Admin</a></li>
    <li><a href="user.php">User</a></li>
</ul>

<!-- ===== COMPANY INTRO ===== -->
<div class="section">
    <h2>🏗️ Welcome to Our Construction Store</h2>
    <p style="font-size:15px;">
        We provide top-quality construction materials for builders, contractors, and individuals.
        Our goal is to deliver strength, durability, and trust in every product.
    </p>
</div>

<!-- ===== SERVICES ===== -->
<div class="section">
    <h2>Our Services</h2>
    <div class="grid">
        <div class="card">
            <h2>🧱</h2>
            <h3>Quality Materials</h3>
            <p>Premium cement, steel, and bricks</p>
        </div>

        <div class="card">
            <h2>🚚</h2>
            <h3>Fast Delivery</h3>
            <p>Quick and safe transportation</p>
        </div>

        <div class="card">
            <h2>💰</h2>
            <h3>Best Prices</h3>
            <p>Affordable rates guaranteed</p>
        </div>

        <div class="card">
            <h2>🔧</h2>
            <h3>Tools Supply</h3>
            <p>All construction tools available</p>
        </div>
    </div>
</div>

<!-- ===== WHY CHOOSE US ===== -->
<div class="section">
    <h2>Why Choose Us?</h2>
    <div class="grid">
        <div class="card">
            <h3>✔ Trusted Brand</h3>
            <p>Serving thousands of customers</p>
        </div>

        <div class="card">
            <h3>✔ High Quality</h3>
            <p>Only certified materials</p>
        </div>

        <div class="card">
            <h3>✔ 24/7 Support</h3>
            <p>We are always available</p>
        </div>

        <div class="card">
            <h3>✔ Secure Orders</h3>
            <p>Safe and reliable shopping</p>
        </div>
    </div>
</div>

<!-- ===== STATS ===== -->
<div class="section stats">
    <div class="stat">
        <h1>500+</h1>
        <p>Products</p>
    </div>

    <div class="stat">
        <h1>1200+</h1>
        <p>Customers</p>
    </div>

    <div class="stat">
        <h1>10+</h1>
        <p>Years Experience</p>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<div id="footer">
    <strong>© 2026 Building Construction Store | Trusted by Professionals</strong>
</div>

</body>
</html>