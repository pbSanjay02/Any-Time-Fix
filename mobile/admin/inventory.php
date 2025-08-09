<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle adding new part
if (isset($_POST['add_part'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $compatible_with = trim($_POST['compatible_with']);
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    
    $stmt = $conn->prepare("INSERT INTO parts (name, category, compatible_with, quantity, price) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $compatible_with, $quantity, $price]);
    
    // Redirect to avoid form resubmission
    header("Location: inventory.php?added=1");
    exit();
}

// Handle updating part quantity
if (isset($_POST['update_quantity'])) {
    $part_id = (int)$_POST['part_id'];
    $quantity = (int)$_POST['quantity'];
    
    $stmt = $conn->prepare("UPDATE parts SET quantity = ? WHERE id = ?");
    $stmt->execute([$quantity, $part_id]);
    
    // Redirect to avoid form resubmission
    header("Location: inventory.php?updated=1");
    exit();
}

// Fetch all parts
$stmt = $conn->query("SELECT * FROM parts ORDER BY category, name");
$parts = $stmt->fetchAll();

// Get low stock items
$lowStockStmt = $conn->query("SELECT COUNT(*) FROM parts WHERE quantity <= 5");
$lowStockCount = $lowStockStmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Mobile Repair Services</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-dashboard">
        <header class="dashboard-header">
            <h1>Inventory Management</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="../index.php">Home</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <?php if (isset($_GET['added'])): ?>
                <div class="alert success">New part added successfully!</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert success">Inventory updated successfully!</div>
            <?php endif; ?>
            
            <?php if ($lowStockCount > 0): ?>
                <div class="alert warning"><?= $lowStockCount ?> items are low in stock (5 or fewer remaining).</div>
            <?php endif; ?>
            
            <div class="inventory-grid">
                <section class="add-part-form">
                    <h2>Add New Part</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Part Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="screen">Screen</option>
                                <option value="battery">Battery</option>
                                <option value="charging_port">Charging Port</option>
                                <option value="camera">Camera</option>
                                <option value="speaker">Speaker</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="compatible_with">Compatible With</label>
                            <input type="text" id="compatible_with" name="compatible_with" placeholder="e.g., iPhone 13, Samsung S21">
                        </div>
                        <div class="form-group">
                            <label for="quantity">Quantity</label>
                            <input type="number" id="quantity" name="quantity" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="price">Price (₹)</label>
                            <input type="number" id="price" name="price" min="0" step="0.01" required>
                        </div>
                        <button type="submit" name="add_part" class="btn-primary">Add Part</button>
                    </form>
                </section>
                
                <section class="inventory-list">
                    <h2>Current Inventory</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Compatible With</th>
                                    <th>Quantity</th>
                                    <th>Price (₹)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($parts as $part): ?>
                                <tr class="<?= $part['quantity'] <= 5 ? 'low-stock' : '' ?>">
                                    <td>#<?= $part['id'] ?></td>
                                    <td><?= htmlspecialchars($part['name']) ?></td>
                                    <td><?= ucfirst(htmlspecialchars($part['category'])) ?></td>
                                    <td><?= htmlspecialchars($part['compatible_with']) ?></td>
                                    <td>
                                        <form method="POST" class="quantity-form">
                                            <input type="hidden" name="part_id" value="<?= $part['id'] ?>">
                                            <input type="number" name="quantity" value="<?= $part['quantity'] ?>" min="0" class="quantity-input">
                                            <button type="submit" name="update_quantity" class="btn-update">Update</button>
                                        </form>
                                    </td>
                                    <td>₹<?= number_format($part['price'], 2) ?></td>
                                    <td>
                                        <a href="part_history.php?id=<?= $part['id'] ?>" class="btn-view">History</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>