<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all customers
$stmt = $conn->query("SELECT u.*, 
                      (SELECT COUNT(*) FROM repair_requests WHERE user_id = u.id) as repair_count 
                      FROM users u 
                      ORDER BY u.name ASC");
$customers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Mobile Repair Services</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-dashboard">
        <header class="dashboard-header">
            <h1>Customer Management</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="../index.php">Home</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <section class="customers-list">
                <div class="table-controls">
                    <h2>Registered Customers</h2>
                    <div class="filters">
                        <form method="GET" class="filter-form">
                            <div class="form-group">
                                <input type="text" name="search" placeholder="Search by name or email..." 
                                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            </div>
                            <button type="submit" class="btn-filter">Search</button>
                            <a href="customers.php" class="btn-reset">Reset</a>
                        </form>
                    </div>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Repairs</th>
                                <th>Registered On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td>#<?= $customer['id'] ?></td>
                                <td><?= htmlspecialchars($customer['name']) ?></td>
                                <td><?= htmlspecialchars($customer['email']) ?></td>
                                <td><?= htmlspecialchars($customer['phone']) ?></td>
                                <td><?= $customer['repair_count'] ?></td>
                                <td><?= date('M d, Y', strtotime($customer['created_at'])) ?></td>
                                <td>
                                    <a href="customer_details.php?id=<?= $customer['id'] ?>" class="btn-view">View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>