<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = '';
$message_class = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = mysqli_connect('localhost', 'root', '', 'website_db');
    
    if ($conn) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $message_text = mysqli_real_escape_string($conn, $_POST['message']);
        
        $sql = "INSERT INTO contacts (name, email, phone, message) 
                VALUES ('$name', '$email', '$phone', '$message_text')";
        
        if (mysqli_query($conn, $sql)) {
            $message = "✓ Message sent successfully!";
            $message_class = "success-msg";
        } else {
            $message = "✗ Error: " . mysqli_error($conn);
            $message_class = "error-msg";
        }
        mysqli_close($conn);
    } else {
        $message = "✗ Database connection failed!";
        $message_class = "error-msg";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | TechSolutions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h2>TechSolutions</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="contact-section">
        <div class="container">
            <div class="contact-header">
                <h1>Get In Touch</h1>
                <p>We'd love to hear from you</p>
            </div>
            
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div>
                            <h3>Visit Us</h3>
                            <p>123 Business Avenue, Karachi, Pakistan</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📞</div>
                        <div>
                            <h3>Call Us</h3>
                            <p>+92 300 1234567</p>
                            <p>+92 321 7654321</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">✉️</div>
                        <div>
                            <h3>Email Us</h3>
                            <p>info@techsolutions.com</p>
                            <p>support@techsolutions.com</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form-wrapper">
                    <?php if($message): ?>
                        <div class="<?php echo $message_class; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Full Name *" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email Address *" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Phone Number *" required>
                        </div>
                        
                        <div class="form-group">
                            <textarea name="message" rows="5" placeholder="Your Message *" required></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">Send Message →</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>TechSolutions</h3>
                    <p>Creating digital solutions for modern businesses.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p>📞 +92 300 1234567</p>
                    <p>✉️ info@techsolutions.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 TechSolutions. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>