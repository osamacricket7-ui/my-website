<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/database.php';

// Delete message
if(isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM contacts WHERE id = $id");
    echo "<script>window.location.href = 'contacts.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin Panel</title>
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
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            color: white;
            font-size: 1.5rem;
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

        .main-content {
            margin-left: 280px;
            padding: 20px;
        }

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
        }

        .logout-btn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .messages-section {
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

        .badge-count {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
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
            padding: 12px;
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            font-size: 0.85rem;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge-service {
            background: #667eea;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            display: inline-block;
        }

        .view-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
        }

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
            border-radius: 15px;
            animation: slideDown 0.3s;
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
            padding: 15px 20px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close {
            font-size: 28px;
            cursor: pointer;
        }

        .modal-body {
            padding: 20px;
        }

        .message-field {
            margin-bottom: 15px;
        }

        .message-field label {
            font-weight: 600;
            color: #475569;
            display: block;
            margin-bottom: 5px;
        }

        .message-field .value {
            background: #f8fafc;
            padding: 10px;
            border-radius: 8px;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>AdminPanel</h2>
            <p>Welcome back, <?php echo $_SESSION['username']; ?></p>
        </div>
        <div class="sidebar-menu">
            <div class="menu-item">
                <a href="index.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="menu-item active">
                <a href="contacts.php">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="welcome">
                <h3>All Messages</h3>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>

        <div class="messages-section">
            <div class="section-header">
                <h3><i class="fas fa-envelope"></i> Contact Form Submissions</h3>
                <?php
                $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts"))['total'];
                ?>
                <span class="badge-count"><?php echo $total; ?> Messages</span>
            </div>
            <div class="messages-table">
                <?php
                $contacts = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC");
                if(mysqli_num_rows($contacts) > 0):
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Subject</th>
                            <th>Service</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($contacts)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                <small><?php echo !empty($row['company']) ? htmlspecialchars($row['company']) : '-'; ?></small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['email']); ?><br>
                                <small><?php echo htmlspecialchars($row['phone']); ?></small>
                            </td>
                            <td><?php echo !empty($row['subject']) ? htmlspecialchars(substr($row['subject'], 0, 30)) : '-'; ?></td>
                            <td><span class="badge-service"><?php echo !empty($row['service_type']) ? htmlspecialchars($row['service_type']) : 'N/A'; ?></span></td>
                            <td><?php echo !empty($row['city']) ? htmlspecialchars($row['city']) : '-'; ?>, <?php echo !empty($row['country']) ? htmlspecialchars($row['country']) : '-'; ?></td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <button class="view-btn" onclick='viewMessage(<?php echo json_encode($row, JSON_HEX_TAG); ?>)'>View</button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete?')">Delete</a>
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

    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Message Details</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="message-field">
                    <label>Name:</label>
                    <div class="value" id="viewName"></div>
                </div>
                <div class="message-field">
                    <label>Email:</label>
                    <div class="value" id="viewEmail"></div>
                </div>
                <div class="message-field">
                    <label>Phone:</label>
                    <div class="value" id="viewPhone"></div>
                </div>
                <div class="message-field">
                    <label>Company:</label>
                    <div class="value" id="viewCompany"></div>
                </div>
                <div class="message-field">
                    <label>Subject:</label>
                    <div class="value" id="viewSubject"></div>
                </div>
                <div class="message-field">
                    <label>Service:</label>
                    <div class="value" id="viewService"></div>
                </div>
                <div class="message-field">
                    <label>Location:</label>
                    <div class="value" id="viewLocation"></div>
                </div>
                <div class="message-field">
                    <label>Message:</label>
                    <div class="value" id="viewMessage"></div>
                </div>
                <div class="message-field">
                    <label>Date:</label>
                    <div class="value" id="viewDate"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewMessage(row) {
            document.getElementById('viewName').innerHTML = row.name || '-';
            document.getElementById('viewEmail').innerHTML = row.email || '-';
            document.getElementById('viewPhone').innerHTML = row.phone || '-';
            document.getElementById('viewCompany').innerHTML = row.company || '-';
            document.getElementById('viewSubject').innerHTML = row.subject || '-';
            document.getElementById('viewService').innerHTML = row.service_type || '-';
            document.getElementById('viewLocation').innerHTML = (row.city ? row.city : '-') + ', ' + (row.country ? row.country : '-');
            document.getElementById('viewMessage').innerHTML = row.message || '-';
            document.getElementById('viewDate').innerHTML = row.created_at || '-';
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