<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in (you should implement proper authentication)
// For now, this is a basic check
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get all feedback or filter by status
$status_filter = isset($_GET['status']) ? htmlspecialchars($_GET['status']) : '';
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';

$query = "SELECT * FROM feedback WHERE 1=1";
$params = [];

if ($status_filter) {
    $query .= " AND status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR message LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $feedback_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $action = htmlspecialchars($_POST['action']);
    
    if ($feedback_id && in_array($action, ['read', 'responded', 'new'])) {
        $stmt = $pdo->prepare("UPDATE feedback SET status = ? WHERE id = ?");
        $stmt->execute([$action, $feedback_id]);
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}

// Count feedback by status
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM feedback GROUP BY status");
$status_counts = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $status_counts[$row['status']] = $row['count'];
}

$total_feedback = array_sum($status_counts);
$new_feedback = $status_counts['new'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Management - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #a56cb7;
            --secondary: #f8b5d3;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --light: #f8f9fa;
            --dark: #343a40;
            --text: #666;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--text);
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar h2 {
            padding: 20px 15px;
            font-size: 1.3rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            gap: 10px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: rgba(255, 255, 255, 0.2);
            padding-left: 30px;
        }

        .sidebar ul li a i {
            width: 20px;
        }

        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .header h1 {
            color: var(--dark);
            margin-bottom: 10px;
        }

        .header p {
            color: var(--text);
            font-size: 0.9rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--primary);
        }

        .stat-card.warning {
            border-left-color: var(--danger);
        }

        .stat-card.info {
            border-left-color: var(--info);
        }

        .stat-card h3 {
            color: var(--text);
            font-size: 0.9rem;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-card.warning .number {
            color: var(--danger);
        }

        .stat-card.info .number {
            color: var(--info);
        }

        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filters input,
        .filters select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }

        .filters button {
            padding: 10px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filters button:hover {
            background: #8a5a94;
        }

        .feedback-list {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .feedback-item {
            padding: 20px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .feedback-item:hover {
            background: #f9f9f9;
        }

        .feedback-item:last-child {
            border-bottom: none;
        }

        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }

        .feedback-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
        }

        .feedback-email {
            color: var(--text);
            font-size: 0.9rem;
            margin-top: 3px;
        }

        .feedback-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge.new {
            background: #fff3cd;
            color: #856404;
        }

        .badge.read {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge.responded {
            background: #d4edda;
            color: #155724;
        }

        .rating-stars {
            color: #ffc107;
            margin-right: 10px;
        }

        .feedback-subject {
            font-weight: 500;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .feedback-message {
            color: var(--text);
            line-height: 1.6;
            margin-bottom: 10px;
            padding: 10px;
            background: #f9f9f9;
            border-left: 3px solid var(--primary);
            border-radius: 3px;
        }

        .feedback-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 0.85rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-read {
            background: var(--info);
            color: white;
        }

        .btn-respond {
            background: var(--success);
            color: white;
        }

        .btn-new {
            background: var(--warning);
            color: #333;
        }

        .btn-sm:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text);
        }

        .empty-state i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--dark);
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                width: calc(100% - 200px);
                padding: 15px;
            }

            .filters {
                flex-direction: column;
            }

            .filters input,
            .filters select {
                width: 100%;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="add_design.php"><i class="fas fa-plus"></i> Add Design</a></li>
                <li><a href="edit_design.php"><i class="fas fa-edit"></i> Edit Design</a></li>
                <li><a href="delete_design.php"><i class="fas fa-trash"></i> Delete Design</a></li>
                <li><a href="feedback.php" class="active"><i class="fas fa-comments"></i> Feedback</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-comments"></i> Feedback Management</h1>
                <p>Manage and respond to customer feedback</p>
            </div>

            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Feedback</h3>
                    <div class="number"><?php echo $total_feedback; ?></div>
                </div>
                <div class="stat-card warning">
                    <h3>New Feedback</h3>
                    <div class="number"><?php echo $new_feedback; ?></div>
                </div>
                <div class="stat-card info">
                    <h3>Read</h3>
                    <div class="number"><?php echo $status_counts['read'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Responded</h3>
                    <div class="number"><?php echo $status_counts['responded'] ?? 0; ?></div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filters">
                <form method="GET" style="display: flex; gap: 10px; width: 100%; flex-wrap: wrap;">
                    <input type="text" name="search" placeholder="Search feedback..." value="<?php echo $search; ?>">
                    <select name="status">
                        <option value="">All Status</option>
                        <option value="new" <?php echo $status_filter === 'new' ? 'selected' : ''; ?>>New</option>
                        <option value="read" <?php echo $status_filter === 'read' ? 'selected' : ''; ?>>Read</option>
                        <option value="responded" <?php echo $status_filter === 'responded' ? 'selected' : ''; ?>>Responded</option>
                    </select>
                    <button type="submit"><i class="fas fa-search"></i> Filter</button>
                </form>
            </div>

            <!-- Feedback List -->
            <div class="feedback-list">
                <?php if (empty($feedbacks)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No Feedback Found</h3>
                        <p>There are no feedback entries matching your criteria.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($feedbacks as $feedback): ?>
                        <div class="feedback-item">
                            <div class="feedback-header">
                                <div>
                                    <div class="feedback-name"><?php echo htmlspecialchars($feedback['name']); ?></div>
                                    <div class="feedback-email"><?php echo htmlspecialchars($feedback['email']); ?></div>
                                </div>
                                <span class="badge <?php echo $feedback['status']; ?>">
                                    <?php echo ucfirst($feedback['status']); ?>
                                </span>
                            </div>
                            
                            <div class="feedback-meta">
                                <?php if (!empty($feedback['phone'])): ?>
                                    <span><i class="fas fa-phone"></i> <?php echo htmlspecialchars($feedback['phone']); ?></span>
                                <?php endif; ?>
                                <?php if ($feedback['rating'] > 0): ?>
                                    <span class="rating-stars">
                                        <?php echo str_repeat('★', $feedback['rating']) . str_repeat('☆', 5 - $feedback['rating']); ?>
                                        (<?php echo $feedback['rating']; ?>/5)
                                    </span>
                                <?php endif; ?>
                                <span><i class="fas fa-calendar"></i> <?php echo date('M d, Y h:i A', strtotime($feedback['created_at'])); ?></span>
                            </div>

                            <div class="feedback-subject">
                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($feedback['subject']); ?>
                            </div>

                            <div class="feedback-message">
                                <?php echo htmlspecialchars($feedback['message']); ?>
                            </div>

                            <div class="feedback-actions">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $feedback['id']; ?>">
                                    <?php if ($feedback['status'] !== 'new'): ?>
                                        <button type="submit" name="action" value="new" class="btn-sm btn-new">
                                            <i class="fas fa-circle"></i> Mark as New
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($feedback['status'] !== 'read'): ?>
                                        <button type="submit" name="action" value="read" class="btn-sm btn-read">
                                            <i class="fas fa-eye"></i> Mark as Read
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($feedback['status'] !== 'responded'): ?>
                                        <button type="submit" name="action" value="responded" class="btn-sm btn-respond">
                                            <i class="fas fa-reply"></i> Mark as Responded
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
