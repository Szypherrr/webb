<?php 
$pageTitle = "About | Cyber Campaign";
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<section class="page-header">
    <h1>About Our Campaign</h1>
</section>

<section class="container content-section">
    <div class="glassmorphism p-3 text-center">
        <h2>Mission & Vision</h2>
        <p>Our mission is to democratize cybersecurity knowledge, ensuring everyone has the tools to protect themselves online. We envision a digital world where privacy is respected and threats are neutralized through collective awareness.</p>
    </div>

    <h2 class="mt-4 text-center">Timeline of Cyber Threats</h2>
    <div class="timeline">
        <div class="glassmorphism timeline-item">
            <h4>1988 - The Morris Worm</h4>
            <p>The first computer worm distributed via the Internet, highlighting early vulnerabilities.</p>
        </div>
        <div class="glassmorphism timeline-item">
            <h4>2000 - ILOVEYOU Virus</h4>
            <p>A massive phishing attack demonstrating the power of social engineering.</p>
        </div>
        <div class="glassmorphism timeline-item">
            <h4>2017 - WannaCry Ransomware</h4>
            <p>A global attack encrypting hundreds of thousands of computers, demanding Bitcoin.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>