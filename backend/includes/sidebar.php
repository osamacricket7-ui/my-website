<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>AdminPanel</h2>
        <p>Welcome back, <?php echo $_SESSION['username']; ?></p>
    </div>
    <div class="sidebar-menu">
        <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <a href="index.php">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </div>
        <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : ''; ?>">
            <a href="contacts.php">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
            </a>
        </div>
    </div>
</div>