<?php 
$pageTitle = "Contact Us | CyberEdu";
$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs to prevent XSS
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $success_msg = "Secure connection established. Thank you, $name. Your encrypted message was received.";
        } else {
            $error_msg = "Invalid email format detected. Please retry.";
        }
    } else {
        $error_msg = "All fields are required to establish a secure connection.";
    }
}

include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<section class="page-header">
    <h1>Secure Comms Channel</h1>
</section>

<section class="container mb-4 text-center">
    <div class="glassmorphism form-container mx-auto">
        <?php if ($success_msg): ?>
            <div class="alert success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="alert error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form action="contact.php" method="POST">
            <div class="input-group">
                <input type="text" name="name" placeholder="Agent Name" required>
            </div>
            <div class="input-group">
                <input type="email" name="email" placeholder="Secure Email Address" required>
            </div>
            <div class="input-group">
                <textarea name="message" rows="5" placeholder="Enter encrypted transmission..." required></textarea>
            </div>
            <button type="submit" class="btn neon-btn w-100">Send Transmission</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>