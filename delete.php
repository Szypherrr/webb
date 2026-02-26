<?php
session_start();

// ================= DATABASE =================
$host = "sql209.infinityfree.com";
$user = "if0_41244408";
$pass = "DG7mvSvTFd";
$db   = "if0_41244408_comments";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("DB Error");

// ================= SETTINGS =================
$admin_password = "admin91";

// ================= GET ID =================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ID.");
}

$id = intval($_GET['id']);
$message = "";

// ================= HANDLE FORM =================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST['admin_pass'] === $admin_password) {

        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php#briefing");
        exit;

    } else {
        $message = "❌ Incorrect Admin Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Delete Panel</title>
</head>
<body style="background:#000; font-family:sans-serif;">

<div style="max-width:400px; margin:100px auto; padding:30px;
background:rgba(255,255,255,0.05);
border:1px solid #ff4d4d;
color:white; text-align:center;">

<h2 style="color:#ff4d4d;">Admin Verification Required</h2>

<p>Delete comment ID: <strong><?php echo $id; ?></strong></p>

<?php if (!empty($message)): ?>
<p style="color:#ff4d4d;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
<input type="password" name="admin_pass" placeholder="Enter Admin Password"
required style="width:100%; padding:10px; margin-bottom:15px;
background:#000; border:1px solid #ff4d4d; color:white;">

<button type="submit"
style="width:100%; padding:10px; background:#ff4d4d;
border:none; color:white; font-weight:bold; cursor:pointer;">
Confirm Delete
</button>
</form>

<br>
<a href="index.php#briefing"
style="color:#aaa; text-decoration:none; font-size:0.8rem;">
Cancel
</a>

</div>

</body>
</html>