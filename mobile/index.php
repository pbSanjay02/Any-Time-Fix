<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnyTimeFix: An Intelligent Mobile Service Dispatch and Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="main-nav">
            <div class="logo">
                    <a href="index.php">
                        <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img">
                        <span>AnyTimeFix</span>
                    </a>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#brands">Brands</a></li>
                    <li><a href="#process">Process</a></li>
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
                    <?php endif; ?>
                </ul>
            </nav>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>An Intelligent Mobile Service Dispatch and Tracking System</h1>
            <!-- Add this button -->
            <a href="brand-selection.php" class="hero-btn">Find Your Device</a>
        </section>
            <!-- Hero content -->
        </section>

        <section class="services" id="services">
            <h2>Our Services</h2>
            <div class="service-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <img src="assets/screen-repair.svg" alt="Screen Repair">
                    </div>
                    <h3>Screen Replacement</h3>
                    <p>Professional screen repair service for all major phone brands with warranty.</p>
                    <a href="brand-selection.php" class="service-btn">Select Device</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="assets/battery-repair.svg" alt="Battery Replacement">
                    </div>
                    <h3>Battery Replacement</h3>
                    <p>Get your phone's battery replaced with genuine parts for better performance.</p>
                    <a href="brand-selection.php" class="service-btn">Select Device</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="assets/water-damage.svg" alt="Water Damage Repair">
                    </div>
                    <h3>Water Damage Repair</h3>
                    <p>Expert water damage repair service to save your device.</p>
                    <a href="brand-selection.php" class="service-btn">Select Device</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="assets/software-repair.svg" alt="Software Issues">
                    </div>
                    <h3>Software Issues</h3>
                    <p>Fix software problems, updates, and data recovery services.</p>
                    <a href="brand-selection.php" class="service-btn">Select Device</a>
                </div>
            </div>
        </section>

        <section class="brands" id="brands">
            <h2>Brands We Repair</h2>
            <div class="brand-list">
                <a href="model-selection.php?brand=apple" class="brand-item">
                    <img src="assets/brands/apple.svg" alt="Apple">
                    <span>Apple</span>
                </a>
                <a href="model-selection.php?brand=samsung" class="brand-item">
                    <img src="assets/brands/samsung.svg" alt="Samsung">
                    <span>Samsung</span>
                </a>
                <a href="model-selection.php?brand=xiaomi" class="brand-item">
                    <img src="assets/brands/xiaomi.svg" alt="Xiaomi">
                    <span>Xiaomi</span>
                </a>
                <a href="model-selection.php?brand=oppo" class="brand-item">
                    <img src="assets/brands/oppo.svg" alt="OPPO">
                    <span>OPPO</span>
                </a>
                <a href="model-selection.php?brand=vivo" class="brand-item">
                    <img src="assets/brands/vivo.svg" alt="Vivo">
                    <span>Vivo</span>
                </a>
                <a href="model-selection.php?brand=oneplus" class="brand-item">
                    <img src="assets/brands/oneplus.svg" alt="OnePlus">
                    <span>OnePlus</span>
                </a>
                <a href="model-selection.php?brand=google" class="brand-item">
                    <img src="assets/brands/google.svg" alt="Google">
                    <span>Google</span>
                </a>
                <a href="model-selection.php?brand=realme" class="brand-item">
                    <img src="assets/brands/realme.svg" alt="Realme">
                    <span>Realme</span>
                </a>
                <a href="model-selection.php?brand=iqoo" class="brand-item">
                    <img src="assets/brands/IQOO.svg" alt="IQOO">
                    <span>IQOO</span>
                </a>
                <a href="model-selection.php?brand=honor" class="brand-item">
                    <img src="assets/brands/honor.svg" alt="Honor">
                    <span>Honor</span>
                </a>
                <a href="model-selection.php?brand=nothing" class="brand-item">
                    <img src="assets/brands/nothing.svg" alt="Nothing">
                    <span>Nothing</span>
                </a>
                <a href="model-selection.php?brand=poco" class="brand-item">
                    <img src="assets/brands/poco.svg" alt="Poco">
                    <span>Poco</span>
                </a>
                <a href="model-selection.php?brand=tecno" class="brand-item">
                    <img src="assets/brands/tecno.svg" alt="Tecno">
                    <span>Tecno</span>
                </a>
                <a href="brand-selection.php" class="brand-item">
                    <img src="assets/logo.svg" alt="All Brands">
                    <span>All Brands</span>
                </a>
            </div>
        </section>

        <section class="process" id="process">
            <h2>Our Repair Process</h2>
            <div class="process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <img src="assets/book.svg" alt="Book Appointment">
                    </div>
                    <h3>Book Appointment</h3>
                    <p>Schedule a repair service at your convenient time and location.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <img src="assets/diagnostic.svg" alt="Diagnosis">
                    </div>
                    <h3>Device Diagnosis</h3>
                    <p>Our expert technician will diagnose the issue with your device.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <img src="assets/repair.svg" alt="Repair">
                    </div>
                    <h3>Quick Repair</h3>
                    <p>Professional repair service with genuine parts and warranty.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-icon">
                        <img src="assets/delivery.svg" alt="Delivery">
                    </div>
                    <h3>Device Delivery</h3>
                    <p>Get your repaired device back in perfect working condition.</p>
                </div>
            </div>
        </section>

        <!-- Removed the direct booking section -->
    </main>

    <footer>
        <!-- Footer content will go here -->
    </footer>

    <script src="script.js"></script>

    

    <!-- Add this before closing body tag -->
    <a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank">
        <img src="assets/whatsapp.svg" alt="WhatsApp">
        <span>Chat with us</span>
    </a>
</body>
</html>