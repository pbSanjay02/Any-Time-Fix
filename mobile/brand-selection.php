<?php
session_start();
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Your Mobile Phone | Mobile Repair Services</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="main-nav">
            <div class="logo">
                <a href="/">
                    <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img">
                    <span>Mobile Repair</span>
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php#services">Services</a></li>
                <li><a href="index.php#brands">Brands</a></li>
                <li><a href="index.php#process">Process</a></li>
                <?php if(isset($_SESSION['user_type'])): ?>
                    <?php if($_SESSION['user_type'] === 'admin'): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="user/dashboard.php">My Repairs</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">Login</a>
                        <div class="dropdown-menu">
                            <a href="user/login.php">User Login</a>
                            <a href="admin/login.php">Admin Login</a>
                        </div>
                    </li>
                    <li><a href="user/register.php" class="register-btn">Register</a></li>
                    <li><a href="index.php#booking" class="book-now">Book Now</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="brand-selection">
            <div class="container">
                <div class="selection-header">
                    <h1>Repair Your Mobile Phone</h1>
                    <div class="breadcrumb">
                        <a href="index.php">Home</a> &gt; <span>Repair</span>
                    </div>
                </div>
                
                <div class="selection-step">
                    <h2>Select Brand</h2>
                </div>
                
                <div class="search-box">
                    <input type="text" id="brandSearch" placeholder="Search Model">
                    <button type="button"><img src="assets/search.svg" alt="Search"></button>
                </div>
                
                <div class="brand-grid">
                    <a href="model-selection.php?brand=apple" class="brand-card">
                        <img src="assets/brands/apple.svg" alt="Apple">
                        <span>Apple</span>
                    </a>
                    <a href="model-selection.php?brand=samsung" class="brand-card">
                        <img src="assets/brands/samsung.svg" alt="Samsung">
                        <span>Samsung</span>
                    </a>
                    <a href="model-selection.php?brand=xiaomi" class="brand-card">
                        <img src="assets/brands/xiaomi.svg" alt="Xiaomi">
                        <span>Xiaomi</span>
                    </a>
                    <a href="model-selection.php?brand=oppo" class="brand-card">
                        <img src="assets/brands/oppo.svg" alt="OPPO">
                        <span>OPPO</span>
                    </a>
                    <a href="model-selection.php?brand=vivo" class="brand-card">
                        <img src="assets/brands/vivo.svg" alt="Vivo">
                        <span>Vivo</span>
                    </a>
                    <a href="model-selection.php?brand=oneplus" class="brand-card">
                        <img src="assets/brands/oneplus.svg" alt="OnePlus">
                        <span>OnePlus</span>
                    </a>
                    <a href="model-selection.php?brand=google" class="brand-card">
                        <img src="assets/brands/google.svg" alt="Google">
                        <span>Google</span>
                    </a>
                    <a href="model-selection.php?brand=realme" class="brand-card">
                        <img src="assets/brands/realme.svg" alt="Realme">
                        <span>Realme</span>
                    </a>
                    <a href="model-selection.php?brand=iqoo" class="brand-card">
                        <img src="assets/brands/IQOO.svg" alt="IQOO">
                        <span>IQOO</span>
                    </a>
                    <a href="model-selection.php?brand=honor" class="brand-card">
                        <img src="assets/brands/honor.svg" alt="Honor">
                        <span>Honor</span>
                    </a>
                    <a href="model-selection.php?brand=nothing" class="brand-card">
                        <img src="assets/brands/nothing.svg" alt="Nothing">
                        <span>Nothing</span>
                    </a>
                    <a href="model-selection.php?brand=poco" class="brand-card">
                        <img src="assets/brands/poco.svg" alt="Poco">
                        <span>Poco</span>
                    </a>
                    <a href="model-selection.php?brand=tecno" class="brand-card">
                        <img src="assets/brands/tecno.svg" alt="Tecno">
                        <span>Tecno</span>
                    </a>
                </div>
                
                <div class="contact-support">
                    <p>Can't find your device? <a href="#">Contact Support</a></p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <!-- Footer content will go here -->
    </footer>

    <a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank">
        <img src="assets/whatsapp.svg" alt="WhatsApp">
        <span>Chat with us</span>
    </a>

    <script>
        // Simple search functionality
        document.getElementById('brandSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const brandCards = document.querySelectorAll('.brand-card');
            
            brandCards.forEach(card => {
                const brandName = card.querySelector('span').textContent.toLowerCase();
                if (brandName.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>