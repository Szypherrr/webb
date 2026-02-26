<?php 
$pageTitle = "Courses | Cyber Training";
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// Array replacing a database
$courses = [
    [
        "title" => "Network Security",
        "icon" => "fa-network-wired",
        "desc" => "Learn how to secure network infrastructures, configure firewalls, and monitor traffic for suspicious activities."
    ],
    [
        "title" => "Ethical Hacking Basics",
        "icon" => "fa-user-secret",
        "desc" => "Understand the attacker's mindset. Learn penetration testing methodologies to find vulnerabilities before bad actors do."
    ],
    [
        "title" => "Web Security",
        "icon" => "fa-globe",
        "desc" => "Protect web applications from common attacks like XSS, CSRF, and SQL Injection."
    ],
    [
        "title" => "Social Engineering",
        "icon" => "fa-users-viewfinder",
        "desc" => "Learn how attackers manipulate human psychology to breach systems and how to build a human firewall."
    ],
    [
        "title" => "Password Security",
        "icon" => "fa-key",
        "desc" => "Deep dive into encryption, hashing, multi-factor authentication, and secure password policies."
    ]
];
?>

<section class="page-header">
    <h1>Training Modules</h1>
    <p>Free, accessible courses to level up your defenses.</p>
</section>

<section class="container grid-layout mt-4 mb-4">
    <?php foreach($courses as $course): ?>
        <div class="glass-card">
            <i class="fa-solid <?php echo $course['icon']; ?> card-icon"></i>
            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
            <p><?php echo htmlspecialchars($course['desc']); ?></p>
            <a href="#" class="btn neon-btn mt-2">Learn More</a>
        </div>
    <?php endforeach; ?>
</section>

<?php include 'includes/footer.php'; ?>