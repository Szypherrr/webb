<?php
// ================= DATABASE CONNECTION =================
$host = "sql209.infinityfree.com";
$user = "if0_41244408";
$pass = "DG7mvSvTFd"; // ⚠️ CHANGE THIS
$db   = "if0_41244408_comments";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ================= INSERT COMMENT =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['transmit'])) {

    $username = trim($_POST['username']);
    $message  = trim($_POST['message']);

    if (!empty($username) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO comments (username, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $message);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "#briefing");
    exit;
}

// ================= FETCH COMMENTS =================
$result = $conn->query("SELECT * FROM comments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Community Briefing</title>
</head>
<body style="background:#000;">

<section class="comment-section" id="briefing">
    <div style="max-width:700px; margin:auto; font-family:sans-serif; color:white; padding:20px;">
        
        <h2 style="text-align:center; color:#00f2ff;">Community Briefing</h2>
        
        <!-- ================= FORM ================= -->
        <form method="POST" style="margin-bottom:30px; padding:20px; background:rgba(255,255,255,0.05); border:1px solid #00f2ff;">
            
            <input type="text" name="username" placeholder="Codename" required
            style="width:100%; padding:10px; margin-bottom:10px; background:#000; border:1px solid #00f2ff; color:#fff;">
            
            <textarea name="message" rows="3" placeholder="Message..." required
            style="width:100%; padding:10px; margin-bottom:10px; background:#000; border:1px solid #00f2ff; color:#fff;"></textarea>
            
            <button type="submit" name="transmit"
            style="width:100%; padding:10px; background:#00f2ff; font-weight:bold; cursor:pointer;">
                Transmit
            </button>
        </form>

        <!-- ================= COMMENTS ================= -->
        <div class="comment-feed">

            <?php if ($result && $result->num_rows > 0): ?>
                
                <?php while($row = $result->fetch_assoc()): ?>
                    
                    <div style="padding:15px; margin-bottom:10px; border-left:4px solid #00f2ff; background:rgba(255,255,255,0.02);">
                        
                        <strong style="color:#00f2ff;">
                            <?php echo htmlspecialchars($row['username']); ?>
                        </strong>

                        <span style="font-size:0.8rem; color:#aaa; float:right;">
                            <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                        </span>

                        <p style="margin-top:5px;">
                            <?php echo $row['message']; ?>
                            
                        </p>
                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           style="color:#ff4d4d; font-size:0.8rem; text-decoration:none;">
                           [ DELETE ]
                        </a>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>
                <p style="text-align:center; opacity:0.5;">No transmissions found.</p>
            <?php endif; ?>

        </div>
    </div>
</section>

</body>
</html>