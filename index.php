<?php
$pageTitle = "SHAREit For iOS";
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($pageTitle); ?></title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:'Segoe UI',Arial,sans-serif;
    background:#f4f8ff;
    color:#333;
    line-height:1.8;
}

/*==========================
    MAIN CONTAINER
==========================*/

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
}

/*==========================
      HERO SECTION
==========================*/

.hero{
    margin:60px auto;
    background:#ffffff;
    border-radius:30px;
    padding:90px 70px;
    text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
    position:relative;
    overflow:hidden;
}

.hero::before{
    content:"";
    position:absolute;
    width:420px;
    height:420px;
    background:#2563eb;
    border-radius:50%;
    top:-220px;
    right:-180px;
    opacity:.07;
}

.hero::after{
    content:"";
    position:absolute;
    width:350px;
    height:350px;
    background:#06b6d4;
    border-radius:50%;
    left:-170px;
    bottom:-170px;
    opacity:.07;
}

.hero-badge{
    display:inline-block;
    padding:10px 22px;
    background:#e8f1ff;
    color:#2563eb;
    font-size:14px;
    font-weight:700;
    border-radius:50px;
    margin-bottom:25px;
    letter-spacing:.5px;
}

.hero h1{
    max-width:900px;
    margin:auto;
    font-size:48px;
    line-height:1.35;
    color:#0f172a;
    margin-bottom:28px;
}

.hero p{
    max-width:830px;
    margin:auto;
    font-size:18px;
    color:#5b6475;
    line-height:2;
    margin-bottom:45px;
    text-align:center;
}

.hero-btn{
    display:inline-block;
    padding:18px 42px;
    background:linear-gradient(135deg,#2563eb,#4f46e5);
    color:#fff;
    text-decoration:none;
    border-radius:60px;
    font-size:18px;
    font-weight:700;
    transition:.35s;
    box-shadow:0 15px 35px rgba(37,99,235,.30);
}

.hero-btn:hover{
    transform:translateY(-5px);
    box-shadow:0 22px 40px rgba(37,99,235,.40);
}

/*==========================
      RESPONSIVE
==========================*/

@media(max-width:768px){

.hero{
    padding:50px 25px;
}

.hero h1{
    font-size:32px;
}

.hero p{
    font-size:16px;
}

.hero-btn{
    width:100%;
}

}

</style>

</head>

<body>




<div class="container">

<section class="hero">

<?php
$badge = "🚀 Fast • Secure • Cross Platform";

$title = "Download the Latest SHAREit for iOS – Free Cross-Platform Sharing Without Data, iTunes, or Cables";

$description = 'Switching to an iPhone often feels exciting until the moment important files need to be shared with another device. Photos remain stuck on one phone, videos take forever to upload, and large documents refuse to send through regular messaging apps. Daily tasks become even more frustrating when an iPhone needs to exchange data with an Android phone, Windows PC, or another platform. <strong>SHAREit For iOS</strong> solves these common transfer problems by providing a fast and simple way to share photos, videos, music, documents, and other files without relying on cables or slow internet connections.';

$buttonText = "Download SHAREit For iOS Now";

$buttonLink = "https://liteshareitapk.com/for-ios/";
?>

<span class="hero-badge">
    <?= $badge; ?>
</span>

<h1>
    <?= $title; ?>
</h1>

<p>
    <?= $description; ?>
</p>

<a href="<?= $buttonLink; ?>" class="hero-btn" target="_blank" rel="noopener">
    <?= $buttonText; ?>
</a>

</section>


<style>

.features{
    margin:70px 0;
    background:#ffffff;
    border-radius:30px;
    padding:80px 70px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.features h2{
    text-align:center;
    font-size:42px;
    color:#0f172a;
    margin-bottom:60px;
    line-height:1.3;
}

.feature-item{
    max-width:900px;
    margin:0 auto 45px;
    padding-bottom:40px;
    border-bottom:1px solid #e5e7eb;
}

.feature-item:last-child{
    border-bottom:none;
    padding-bottom:0;
    margin-bottom:0;
}

.feature-item h3{
    text-align:center;
    font-size:28px;
    color:#2563eb;
    margin-bottom:18px;
    line-height:1.4;
}

.feature-item p{
    text-align:center;
    font-size:18px;
    line-height:2;
    color:#555;
}

@media(max-width:768px){

.features{
    padding:50px 25px;
}

.features h2{
    font-size:32px;
    margin-bottom:45px;
}

.feature-item h3{
    font-size:24px;
}

.feature-item p{
    font-size:16px;
    line-height:1.9;
}

}

</style>

<?php

$featuresTitle = "Features SHAREit For iOS";

$features = [

[
"title" => "Lightning-Fast File Sharing",
"description" => "Waiting several minutes to send a large video or photo collection can quickly become frustrating. SHAREit speeds up the entire process by transferring files much faster than traditional wireless methods. Images, videos, documents, music, and apps can be shared in moments without reducing their original quality or using mobile data."
],

[
"title" => "Reliable Privacy Protection",
"description" => "Personal files deserve more than basic security. Every transfer is designed to keep your content protected while moving between devices, giving users greater confidence when sharing private documents, photos, or other important files."
],

[
"title" => "Works Across Multiple Platforms",
"description" => "Different operating systems often create unnecessary barriers during file transfers. SHAREit removes those limitations by allowing compatible devices to exchange content smoothly, making it easier to move files between smartphones, tablets, and computers regardless of file format or size."
],

[
"title" => "Built-In Music Player",
"description" => "Listening to music becomes more convenient when everything is available in one place. Instead of switching between multiple apps, the integrated audio player lets users organize playlists and enjoy their favorite songs with a clean and easy-to-use interface."
],

[
"title" => "Smart Phone Cleaner in SHAREit For iOS",
"description" => "Storage fills up over time with temporary files and unnecessary data that most people never notice. The built-in cleaning tool helps identify unwanted files, clears digital clutter, and creates extra storage space without making device management complicated."
],

[
"title" => "Duplicate Photo Finder",
"description" => "Photo galleries often contain multiple copies of the same picture, wasting valuable storage. This feature automatically detects similar or duplicate images, allowing users to remove unnecessary copies while keeping the best memories safely stored."
],

[
"title" => "Video Compression Tool",
"description" => "Large video files can consume a significant amount of storage and take longer to share. The compression feature reduces file size while maintaining good visual quality, making videos easier to store, transfer, and upload without sacrificing the viewing experience."
],

[
"title" => "Phone-to-Phone Migration",
"description" => "Buying a new device should not mean starting from scratch. The phone migration feature makes it simple to move contacts, photos, videos, documents, and other essential data from an old device to a new one without requiring an internet connection."
],

[
"title" => "Private Storage Space",
"description" => "Some files are meant to stay personal. A dedicated private storage area provides an additional layer of protection, allowing sensitive photos, documents, and other confidential content to remain accessible only to the device owner."
],

[
"title" => "Charging Animations",
"description" => "Even routine charging sessions can feel more enjoyable with animated visual effects. Custom charging animations add a modern and interactive touch whenever the device is connected to power, making the experience more engaging."
]

];

?>

<section class="features">

<h2><?= $featuresTitle; ?></h2>

<?php foreach($features as $feature): ?>

<div class="feature-item">

<h3><?= $feature['title']; ?></h3>

<p><?= $feature['description']; ?></p>

</div>

<?php endforeach; ?>

</section>




<style>

.install-section{
    margin:70px 0;
    background:#ffffff;
    border-radius:30px;
    padding:80px 70px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.install-section h2{
    text-align:center;
    font-size:42px;
    color:#0f172a;
    line-height:1.3;
    margin-bottom:25px;
}

.install-section p{
    max-width:850px;
    margin:0 auto 40px;
    text-align:center;
    font-size:18px;
    color:#5b6475;
    line-height:2;
}

.install-steps{
    max-width:750px;
    margin:0 auto;
}

.install-steps li{
    font-size:18px;
    color:#374151;
    line-height:1.9;
    margin-bottom:18px;
    padding-left:8px;
}

.install-steps li::marker{
    color:#2563eb;
    font-weight:bold;
}

@media(max-width:768px){

.install-section{
    padding:50px 25px;
}

.install-section h2{
    font-size:32px;
}

.install-section p{
    font-size:16px;
}

.install-steps li{
    font-size:16px;
}

}

</style>

<?php

$installTitle = "How to Download and Install SHAREit for iOS on iPhone?";

$installDescription = "Once you're ready to use SHAREit on your iPhone, the installation process only takes a few minutes. Simply use the download button provided above, then follow these steps to get the app up and running.";

$installSteps = [

'Tap the <strong>Download</strong> button available on this page.',

'Wait until the download process is complete.',

'Open the downloaded file or the App Store page if you\'re redirected.',

'Tap <strong>Install</strong> and allow the installation to finish.',

'Launch SHAREit from your iPhone\'s Home Screen.',

'Grant the required permissions for photos, storage, and nearby devices when prompted.',

'Complete the initial setup and start sharing files with other compatible devices.'

];

?>

<section class="install-section">

<h2><?= $installTitle; ?></h2>

<p><?= $installDescription; ?></p>

<ol class="install-steps">

<?php foreach($installSteps as $step): ?>

<li><?= $step; ?></li>

<?php endforeach; ?>

</ol>

</section>




<style>

.use-section{
    margin:70px 0;
    background:#ffffff;
    border-radius:30px;
    padding:80px 70px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.use-section h2{
    text-align:center;
    font-size:42px;
    color:#0f172a;
    line-height:1.3;
    margin-bottom:25px;
}

.use-section p{
    max-width:850px;
    margin:0 auto 40px;
    text-align:center;
    font-size:18px;
    color:#5b6475;
    line-height:2;
}

.use-steps{
    max-width:760px;
    margin:0 auto;
}

.use-steps li{
    font-size:18px;
    color:#374151;
    line-height:1.9;
    margin-bottom:18px;
    padding-left:8px;
}

.use-steps li::marker{
    color:#2563eb;
    font-weight:bold;
}

@media(max-width:768px){

.use-section{
    padding:50px 25px;
}

.use-section h2{
    font-size:32px;
}

.use-section p{
    font-size:16px;
}

.use-steps li{
    font-size:16px;
}

}

</style>

<?php

$useTitle = "How to Use SHAREit iOS?";

$useDescription = "After installing the app, sharing files becomes quick and straightforward. Follow these simple steps to send or receive files on your iPhone.";

$useSteps = [

"Open SHAREit on your iPhone.",

"Allow the necessary permissions if prompted.",

'Tap <strong>Send</strong> to share files or <strong>Receive</strong> to accept incoming files.',

"Select the photos, videos, documents, music, or other files you want to transfer.",

"Connect both devices using the connection method shown in the app.",

"Wait for the receiving device to appear, then tap its name.",

"Confirm the connection request if required.",

"Let the transfer complete, and access your files on the receiving device."

];

?>

<section class="use-section">

<h2><?= $useTitle; ?></h2>

<p><?= $useDescription; ?></p>

<ol class="use-steps">

<?php foreach($useSteps as $step): ?>

<li><?= $step; ?></li>

<?php endforeach; ?>

</ol>

</section>

<style>

.transfer-section{
    margin:70px 0;
    background:#ffffff;
    border-radius:30px;
    padding:80px 70px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.transfer-section h2{
    text-align:center;
    font-size:42px;
    color:#0f172a;
    line-height:1.3;
    margin-bottom:25px;
}

.transfer-section p{
    max-width:850px;
    margin:0 auto 40px;
    text-align:center;
    font-size:18px;
    color:#5b6475;
    line-height:2;
}

.transfer-steps{
    max-width:760px;
    margin:0 auto;
}

.transfer-steps li{
    font-size:18px;
    color:#374151;
    line-height:1.9;
    margin-bottom:18px;
    padding-left:8px;
}

.transfer-steps li::marker{
    color:#2563eb;
    font-weight:bold;
}

@media(max-width:768px){

.transfer-section{
    padding:50px 25px;
}

.transfer-section h2{
    font-size:32px;
}

.transfer-section p{
    font-size:16px;
}

.transfer-steps li{
    font-size:16px;
}

}

</style>

<?php

$transferTitle = "How to Transfer Files from Android to iPhone Using SHAREit?";

$transferDescription = "Moving files from an Android phone to an iPhone is simple when both devices have SHAREit For iOS installed. Follow these steps to complete the transfer.";

$transferSteps = [

'Install and open <strong>SHAREit</strong> on both your Android phone and iPhone.',

'Connect both devices to the same Wi-Fi network or use the connection method provided by the app.',

'On the Android device, tap <strong>Send</strong>.',

'Select the photos, videos, documents, music, or other files you want to transfer.',

'On the iPhone, tap <strong>Receive</strong>.',

'Wait until the Android device detects your iPhone.',

"Tap the iPhone's name to establish the connection.",

'Accept the transfer request if prompted.',

'Wait for the transfer to finish, then open the received files on your iPhone.'

];

?>

<section class="transfer-section">

<h2><?= $transferTitle; ?></h2>

<p><?= $transferDescription; ?></p>

<ol class="transfer-steps">

<?php foreach($transferSteps as $step): ?>

<li><?= $step; ?></li>

<?php endforeach; ?>

</ol>

</section>



<style>

.pc-section{
    margin:70px 0;
    background:#ffffff;
    border-radius:30px;
    padding:80px 70px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
    text-align:center;
}

.pc-section h2{
    font-size:42px;
    color:#0f172a;
    line-height:1.3;
    margin-bottom:25px;
}

.pc-section p{
    max-width:850px;
    margin:0 auto 40px;
    font-size:18px;
    color:#5b6475;
    line-height:2;
}

.pc-btn{
    display:inline-block;
    padding:18px 42px;
    background:linear-gradient(135deg,#2563eb,#4f46e5);
    color:#fff;
    text-decoration:none;
    font-size:18px;
    font-weight:700;
    border-radius:60px;
    transition:.35s;
    box-shadow:0 15px 35px rgba(37,99,235,.30);
}

.pc-btn:hover{
    transform:translateY(-5px);
    box-shadow:0 22px 45px rgba(37,99,235,.40);
}

@media(max-width:768px){

.pc-section{
    padding:50px 25px;
}

.pc-section h2{
    font-size:32px;
}

.pc-section p{
    font-size:16px;
}

.pc-btn{
    display:block;
    width:100%;
}

}

</style>

<?php

$pcTitle = "Connect iPhone to PC with SHAREit";

$pcDescription = "Ready to transfer files between your iPhone and PC without dealing with complicated setup methods? Click the Download button below to get the latest version, install it on your iPhone, and start sharing photos, videos, documents, music, and other files with your computer in just a few simple steps.";

$pcButtonText = "Download SHAREit for PC";

$pcButtonLink = "https://f005.backblazeb2.com/file/shareit.pc.apk/index.html";

?>

<section class="pc-section">

<h2><?= $pcTitle; ?></h2>

<p><?= $pcDescription; ?></p>

<a href="<?= $pcButtonLink; ?>" class="pc-btn" target="_blank" rel="noopener">
    <?= $pcButtonText; ?>
</a>

</section>




<style>

.conclusion-section{
    margin:70px 0;
    background:#ffffff;
    border-radius:30px;
    padding:80px 70px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
    text-align:center;
}

.conclusion-section h2{
    font-size:42px;
    color:#0f172a;
    line-height:1.3;
    margin-bottom:25px;
}

.conclusion-section p{
    max-width:850px;
    margin:0 auto;
    font-size:18px;
    color:#5b6475;
    line-height:2;
}

@media(max-width:768px){

.conclusion-section{
    padding:50px 25px;
}

.conclusion-section h2{
    font-size:32px;
}

.conclusion-section p{
    font-size:16px;
    line-height:1.9;
}

}

</style>

<?php

$conclusionTitle = "Conclusion";

$conclusionText = 'Choosing the right file-sharing app can make everyday transfers faster and far less complicated. Whether you\'re moving photos, videos, documents, or other important files, <strong>SHAREit For iOS</strong> provides a simple way to send content across compatible devices without depending on cables or complicated setup processes. Along with fast transfers, its extra tools for file management, storage cleanup, and media playback add even more value. If you\'re looking for an all-in-one solution to simplify file sharing on your iPhone, SHAREit is a practical choice worth trying.';

?>

<section class="conclusion-section">

<h2><?= $conclusionTitle; ?></h2>

<p><?= $conclusionText; ?></p>

</section>

</div>

</body>
</html>


