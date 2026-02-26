<?php 
$pageTitle = "Resources | CyberEdu";
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<section class="page-header">
    <h1>Toolkits & Resources</h1>
</section>

<section class="container grid-layout mt-4 mb-4">
    <div class="glassmorphism p-3">
        <h3><i class="fa-solid fa-file-pdf text-cyan"></i> Downloads</h3>
        <ul class="resource-list">
            <li><a href="#">Password Policy Template (PDF)</a></li>
            <li><a href="#">Incident Response Checklist (PDF)</a></li>
            <li><a href="#">Phishing Identification Guide (PDF)</a></li>
        </ul>
    </div>

    <div class="glassmorphism p-3">
        <h3><i class="fa-solid fa-toolbox text-cyan"></i> Open Source Tools</h3>
        <ul class="resource-list">
            <li><a href="#">Wireshark (Network Analyzer)</a></li>
            <li><a href="#">Nmap (Port Scanner)</a></li>
            <li><a href="#">KeePass (Password Manager)</a></li>
        </ul>
    </div>
</section>

<?php include 'includes/footer.php'; ?>