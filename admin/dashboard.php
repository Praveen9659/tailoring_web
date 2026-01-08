<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch designs
$stmt = $pdo->query("SELECT * FROM designs ORDER BY created_at DESC");
$designs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Tailoring Unit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                <a class="nav-link" href="add_design.php">Add Design</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manage Designs</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Design operation completed successfully!</div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($designs)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No designs found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($designs as $design): ?>
                            <tr>
                                <td><?php echo $design['id']; ?></td>
                                <td>
                                    <img src="../<?php echo htmlspecialchars($design['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($design['title']); ?>" 
                                         style="width: 80px; height: 80px; object-fit: cover;">
                                </td>
                                <td><?php echo htmlspecialchars($design['title']); ?></td>
                                <td><?php echo htmlspecialchars($design['category']); ?></td>
                                <td>Rs. <?php echo number_format($design['price'], 2); ?></td>
                                <td>
                                    <a href="edit_design.php?id=<?php echo $design['id']; ?>" 
                                       class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete_design.php?id=<?php echo $design['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this design?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <a href="../index.php" class="btn btn-secondary">View Public Site</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>