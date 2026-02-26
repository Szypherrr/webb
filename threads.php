<?php 
$pageTitle = "Threat Awareness | CyberEdu";
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<section class="page-header">
    <h1>Know Your Enemy</h1>
</section>

<section class="container mb-4">
    <div class="glassmorphism threat-box">
        <h3><i class="fa-solid fa-fish threat-icon"></i> Phishing</h3>
        <p>Fraudulent communications that appear to come from a reputable source, usually through email. The goal is to steal sensitive data like credit card and login information.</p>
    </div>
    
    <div class="glassmorphism threat-box mt-2">
        <h3><i class="fa-solid fa-bug threat-icon"></i> Malware</h3>
        <p>Malicious software designed to gain unauthorized access, cause damage, or disrupt a system. Includes viruses, worms, and trojans.</p>
    </div>

    <div class="glassmorphism threat-box mt-2">
        <h3><i class="fa-solid fa-lock threat-icon"></i> Ransomware</h3>
        <p>A type of malware that blocks access to your own data by encrypting it, threatening to publish or delete it unless a ransom is paid.</p>
    </div>

    <div class="glassmorphism threat-box mt-2">
        <h3><i class="fa-solid fa-code threat-icon"></i> SQL Injection & XSS</h3>
        <p>Code injection techniques used to attack data-driven applications by inserting malicious code into input fields.</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>