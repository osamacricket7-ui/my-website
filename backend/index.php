<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-header p {
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu .menu-item {
            padding: 12px 25px;
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .sidebar-menu .menu-item:hover {
            background: rgba(255,255,255,0.1);
        }

        .sidebar-menu .menu-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .sidebar-menu .menu-item a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
            font-weight: 500;
        }

        .sidebar-menu .menu-item i {
            width: 24px;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 20px;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .welcome h3 {
            font-size: 1.3rem;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .welcome p {
            color: #64748b;
            font-size: 0.9rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239,68,68,0.3);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-info h4 {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .stat-info .number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 2rem;
            color: white;
        }

        /* Recent Messages */
        .recent-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .section-header h3 {
            font-size: 1.3rem;
            color: #1e293b;
        }

        .view-all {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .messages-table {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        .message-preview {
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            cursor: pointer;
            color: #667eea;
            font-weight: 500;
        }

        .badge {
            background: #10b981;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .view-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            border: none;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            width: 50%;
            border-radius: 20px;
            animation: slideDown 0.3s;
            max-height: 80vh;
            overflow-y: auto;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.3rem;
        }

        .close {
            font-size: 28px;
            cursor: pointer;
            transition: 0.3s;
        }

        .close:hover {
            transform: scale(1.2);
        }

        .modal-body {
            padding: 25px;
        }

        .message-field {
            margin-bottom: 20px;
        }

        .message-field label {
            font-weight: 600;
            color: #475569;
            display: block;
            margin-bottom: 8px;
        }

        .message-field .value {
            background: #f8fafc;
            padding: 12px;
            border-radius: 10px;
            color: #1e293b;
            word-wrap: break-word;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
            .modal-content {
                width: 90%;
                margin: 10% auto;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>AdminPanel</h2>
            <p>Welcome back, <?php echo $_SESSION['username']; ?></p>
        </div>
        <div class="sidebar-menu">
            <div class="menu-item active">
                <a href="index.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="contacts.php">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="welcome">
                <h3>Dashboard</h3>
                <p>Here's what's happening with your website</p>
            </div>
            <div class="user-info">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>

        <?php
        // Get statistics
        $total_contacts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts"))['total'];
        $today_contacts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts WHERE DATE(created_at) = CURDATE()"))['total'];
        $week_contacts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts WHERE WEEK(created_at) = WEEK(CURDATE())"))['total'];
        ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Total Messages</h4>
                    <div class="number"><?php echo $total_contacts; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-inbox"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Today's Messages</h4>
                    <div class="number"><?php echo $today_contacts; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>This Week</h4>
                    <div class="number"><?php echo $week_contacts; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <div class="recent-section">
            <div class="section-header">
                <h3><i class="fas fa-clock"></i> Recent Messages</h3>
                <a href="contacts.php" class="view-all">View All →</a>
            </div>
            <div class="messages-table">
                <?php
                $recent = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
                if(mysqli_num_rows($recent) > 0):
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($recent)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td class="message-preview" onclick='viewMessage(<?php echo json_encode($row); ?>)'>
                                <?php echo substr(htmlspecialchars($row['message']), 0, 50); ?>...
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <button class="view-btn" onclick='viewMessage(<?php echo json_encode($row); ?>)'>
                                    <i class="fas fa-eye"></i> View
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div style="text-align: center; padding: 50px; color: #94a3b8;">
                    <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                    <p style="margin-top: 15px;">No messages yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-envelope"></i> Message Details</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="message-field">
                    <label><i class="fas fa-user"></i> Name</label>
                    <div class="value" id="viewName"></div>
                </div>
                <div class="message-field">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <div class="value" id="viewEmail"></div>
                </div>
                <div class="message-field">
                    <label><i class="fas fa-phone"></i> Phone</label>
                    <div class="value" id="viewPhone"></div>
                </div>
                <div class="message-field">
                    <label><i class="fas fa-comment"></i> Message</label>
                    <div class="value" id="viewMessage"></div>
                </div>
                <div class="message-field">
                    <label><i class="fas fa-calendar"></i> Received</label>
                    <div class="value" id="viewDate"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewMessage(row) {
            document.getElementById('viewName').innerHTML = row.name;
            document.getElementById('viewEmail').innerHTML = row.email;
            document.getElementById('viewPhone').innerHTML = row.phone;
            document.getElementById('viewMessage').innerHTML = row.message;
            document.getElementById('viewDate').innerHTML = row.created_at;
            document.getElementById('messageModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('messageModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            let modal = document.getElementById('messageModal');
            if(event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>