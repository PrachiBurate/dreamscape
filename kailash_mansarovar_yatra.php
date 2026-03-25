<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>Kailash Mansarovar Yatra | Dreamscape Holidays</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="shortcut icon" href="assets/images/Dreamscap_Logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">

<style>

/* HERO */

.hero{
height:600px;
background:url('assets/images/kailash_yatra/kailash1.jpg') center/cover;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
color:white;
position:relative;
}

.hero::before{
content:'';
position:absolute;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
}

.hero-content{
position:relative;
z-index:2;
color:white !important;

}

.hero h1{
font-size:60px;
font-weight:700;
color:white;

}

.hero h3{
color:white;

}

.section{
padding:50px 0;
}

.section-title{
text-align:center;
font-weight:700;
margin-bottom:30px;
color:#2c3e50;
}

/* CARDS */

.info-card{
background:white;
padding:30px;
border-radius:12px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
transition:0.4s;
height:100%;
}

.info-card:hover{
transform:translateY(-10px);
box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

.info-card img{
width:100%;
margin-bottom:15px;
border-radius: 5px;
height:150px;
}

.gallery img{
width:100%;
border-radius:10px;
margin-bottom:20px;
transition:0.4s;
}

.gallery img:hover{
transform:scale(1.05);
}

.package-card{
background:white;
border-radius:12px;
padding:30px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
text-align:center;
}

.cta{
background:#2c3e50;
color:white;
padding:70px 0;
text-align:center;
}
.note-section{
background:#f4f4f4;
padding:70px 0;
}

.note-title{
display:inline-flex;
align-items:center;
background:#41b300;
color:white;
padding:10px 40px;
border-radius:40px;
font-weight:600;
font-size:20px;
margin-bottom:30px;
}

.note-title img{
width:40px;
margin-right:10px;
}

.note-text{
max-width:800px;
margin:auto;
font-size:20px;
color:#1e3d77;
line-height:1.6;
font-weight:500;
}


.service-box{
background:#fff;
padding:35px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
height:100%;
transition:0.3s;
}

.service-box:hover{
transform:translateY(-6px);
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.service-box h4{
color:#1e3d77;
font-weight:700;
margin-bottom:20px;
}

.service-box ul{
list-style: none;
padding-left: 0;
}

.service-box ul li{
position: relative;
padding-left: 30px;
margin-bottom: 12px;
line-height: 1.6;
}

.service-box ul li::before{
content: "✔";
position: absolute;
left: 0;
top: 0;
color: #2ecc71;
font-weight: bold;
font-size: 18px;
}


.exclude-list{
list-style: none;
padding-left: 0;
}

.exclude-list li{
position: relative;
padding-left: 30px;
margin-bottom: 14px;
font-size: 16px;
line-height: 1.6;
}

.exclude-list li::before{
content: "✖";
position: absolute;
left: 0;
top: 2px;
color: #e74c3c;
font-size: 16px;
font-weight: bold;
}


.package-card{
background:#fff;
padding:30px;
border-radius:14px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
height:100%;

display:flex;
flex-direction:column;
text-align:left;
transition:0.3s;
}

.package-card:hover{
transform:translateY(-6px);
box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.package-card h4{
font-weight:700;
color:#1e3d77;
margin-bottom:5px;
}

.package-days{
color:#28a745;
font-weight:600;
margin-bottom:15px;
}

/* itinerary container */

.package-details{
max-height:280px;
overflow-y:auto;
margin-bottom:15px;
}

/* list styling */

.package-details ul{
padding-left:0;
list-style:none;
}

.package-details ul li{
margin-bottom:8px;
font-size:15px;
line-height:1.5;
}

/* keep day text aligned */

.package-details ul li b{
display:inline-block;
width:65px;
color:#333;
}

/* push button to bottom */

.package-card .btn{
margin-top:auto;
border-radius:30px;
padding:10px;
font-weight:600;
}

.hero {
    height: 650px;
    background: url('assets/images/kailash_yatra/kailash1.jpg') center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.hero::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(0,0,0,0.4), rgba(0,0,0,0.7));
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.hero h1 {
    font-size: 64px;
    font-weight: 800;
    color: #fff;
    letter-spacing: 1px;
}

.hero h3 {
    font-size: 22px;
    color: #EEC41E; /* theme color */
    font-weight: 500;
}

/* ================= THEME ================= */
:root{
  --primary:#EEC41E;
  --dark:#2c3e50;
}

/* ================= HERO ================= */
.hero{
  height:650px;
  background:url('assets/images/kailash_yatra/kailash1.jpg') center/cover;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  position:relative;
}

.hero::before{
  content:'';
  position:absolute;
  width:100%;
  height:100%;
  background:linear-gradient(180deg,rgba(0,0,0,0.4),rgba(0,0,0,0.75));
}

.hero-content{
  position:relative;
  z-index:2;
}

.hero h1{
  font-size:64px;
  font-weight:800;
  letter-spacing:1px;
}

.hero h3{
  color:var(--primary);
  font-size:22px;
  font-weight:500;
}

/* ================= SECTION ================= */
.section{
  padding:50px 0;
}

.section-title{
  text-align:center;
  font-size:42px;
  font-weight:800;
  margin-bottom:50px;
  color:var(--dark);
}

.section-title span{
  color:var(--primary);
}

/* ================= CARDS ================= */
.info-card{
  background:#fff;
  border-radius:20px;
  text-align:center;
  padding:35px 25px;
  box-shadow:0 20px 60px rgba(0,0,0,0.08);
  transition:all 0.4s ease;
  height:100%;
  width:100%; /* IMPORTANT: remove fixed width */
  max-width:360px; /* control size nicely */
  margin:auto; /* center */
  position:relative;
}

/* IMAGE BIGGER */
.info-card img{
  width:100%;
  height:220px;
  object-fit:cover;
  border-radius:14px;
  margin-bottom:20px;
  transition:0.4s ease;
}

/* TITLE */
.info-card h5{
  font-size:20px;
  font-weight:700;
  color:#2c3e50;
  margin-bottom:10px;
}

/* TEXT */
.info-card p{
  font-size:15px;
  color:#6c757d;
  line-height:1.6;
}

/* HOVER EFFECT */
.info-card:hover{
  transform:translateY(-15px) scale(1.03);
  box-shadow:0 30px 80px rgba(0,0,0,0.15);
}

.info-card:hover img{
  transform:scale(1.05);
}

/* FIRST CARD BIGGER (PREMIUM TOUCH) */
/*.row .col-md-3:first-child .info-card{*/
/*  transform:scale(1.08);*/
/*  box-shadow:0 30px 90px rgba(0,0,0,0.18);*/
/*}*/

/* ================= GALLERY ================= */
.gallery img{
  width:100%;
  height:260px;
  object-fit:cover;
  border-radius:12px;
  margin-bottom:20px;
  transition:0.4s;
  cursor:pointer;
}

.gallery img:hover{
  transform:scale(1.08);
}

/* ================= PACKAGE ================= */
.package-card{
  background:#fff;
  padding:30px;
  border-radius:16px;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  height:100%;
  display:flex;
  flex-direction:column;
  transition:0.3s;
}

.package-card:hover{
  transform:translateY(-6px);
  box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.package-card h4{
  font-weight:700;
  color:var(--dark);
}

.package-days{
  color:var(--primary);
  font-weight:600;
}

/* ================= BUTTON ================= */
.btn-success{
  background:var(--primary);
  border:none;
  color:var(--dark);
  font-weight:600;
  border-radius:30px;
}

.btn-success:hover{
  background:#ffd84d;
  color:#000;
}

/* ================= SERVICE BOX ================= */
.service-box{
  background:#fff;
  padding:35px;
  border-radius:16px;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  transition:0.3s;
}

.service-box:hover{
  transform:translateY(-6px);
  box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.service-box h4{
  color:var(--dark);
  font-weight:700;
}

/* ================= INCLUDED LIST ================= */
.service-box ul li::before{
  color:var(--primary);
}

/* ================= EXCLUDE LIST ================= */
.exclude-list li::before{
  color:#e74c3c;
}

/* ================= NOTE SECTION ================= */
.note-section{
  background:#f9f9f9;
}

.note-title{
  background:var(--primary);
  color:var(--dark);
  font-weight:700;
}

.note-text{
  color:var(--dark);
}

/* ================= CTA ================= */
.cta{
  background:var(--dark);
}

/* ================= SCROLLBAR (premium touch) ================= */
::-webkit-scrollbar{
  width:6px;
}

::-webkit-scrollbar-thumb{
  background:var(--primary);
  border-radius:10px;
}
/* ================= GALLERY MODAL ================= */
.gallery-modal{
  display:none;
  position:fixed;
  z-index:9999;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.9);
  text-align:center;
}

/* FIX IMAGE CENTER + SIZE */
.gallery-modal img{
  display:block;
  margin:80px auto;   /* center horizontally */
  max-width:70%;      /* decrease size */
  max-height:75%;
  border-radius:10px;
  box-shadow:0 0 30px rgba(0,0,0,0.5);
}

.close-modal{
  position:absolute;
  top:30px;
  right:40px;
  font-size:40px;
  color:#fff;
  cursor:pointer;
}
</style>

</head>

<body>

<?php include 'navbar.html'; ?>

<!-- HERO -->

<section class="hero">

<div class="hero-content">

<h1>Kailash Mansarovar</h1>
<h3>"Anant Ni Yatraa"</h3>

</div>

</section>


<!-- TRIP HIGHLIGHTS -->

<section class="section">

<div class="container">

<h2 class="section-title">Trip Highlights</h2>

<div class="row">

<div class="col-md-3 mb-4">
<div class="info-card">
<img src="assets/images/kailash_yatra/mt.jpg">
<h5>Mt Kailash Darshan</h5>
<p>Darshan of Mt Kailash (Abode of Lord Shiva) and Lake Mansarovar.</p>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="info-card">
<img src="assets/images/kailash_yatra/team.jpg">
<h5>Experienced Team</h5>
<p>Trip led by trained team leaders with 15 years of experience supported by Sherpas.</p>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="info-card">
<img src="assets/images/kailash_yatra/veg.jpg">
<h5>Vegetarian Meals</h5>
<p>Excellent vegetarian meals served during the entire journey.</p>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="info-card">
<img src="assets/images/kailash_yatra/fullmoon.jpg">
<h5>Full Moon Yatra</h5>
<p>Special departure dates highlighted for full moon pilgrimage.</p>
</div>
</div>

</div>

</div>

</section>



<!-- GALLERY -->

<section class="section bg-light">

<div class="container">

<h2 class="section-title">Journey Gallery</h2>

<div class="row gallery">

<div class="col-md-4">
<img src="assets/images/kailash_yatra/j1.jpg">
</div>

<div class="col-md-4">
<img src="assets/images/kailash_yatra/j2.jpg">
</div>

<div class="col-md-4">
<img src="assets/images/kailash_yatra/j3.jpg">
</div>

<div class="col-md-4">
<img src="assets/images/kailash_yatra/j4.jpg">
</div>

<div class="col-md-4">
<img src="assets/images/kailash_yatra/j5.jpg">
</div>

<div class="col-md-4">
<img src="assets/images/kailash_yatra/j6.jpg">
</div>

</div>

</div>

</section>



<!-- ABOUT -->

<section class="section">

<div class="container">

<h2 class="section-title text-center mb-5">About Kailash Mansarovar</h2>

<!-- Intro Paragraph -->

<div class="row mb-5">
<div class="col-lg-10 mx-auto text-center">
<p>
Since time immemorial, the Kailash-Man Sarovar, nestled in the lap of the Himalayas, has been a symbol of faith in the hearts of every Hindu, not just as an attraction. It is the aspiration of every Hindu to touch the holy land there, enjoy it, and be filled with devotion and be fulfilled once in a lifetime.
</p>
</div>
</div>


<!-- Kailash -->

<div class="row align-items-center mb-5">

<div class="col-lg-6">
<img src="assets/images/kailash_yatra/kailash.jpg" class="img-fluid rounded shadow">
</div>

<div class="col-lg-6">
<h2>Kailash</h2>
<p>
Mount Kailash, considered the center of the earth, is located in western Tibet. The Vedas and Puranas have also sung the glory of Mount Kailash, which is the abode of Mahadev, the destructive power, Parvati, the mother of the universe, and Ganapati, the giver of Riddhi and Siddhi. The gigantic snow-like Shivalinga form of Kailash itself awakens devotion in the consciousness of the devotees as if it were the form of Shiva.
</p>
</div>

</div>


<!-- Mansarovar -->

<div class="row align-items-center flex-lg-row-reverse mb-5">

<div class="col-lg-6">
<img src="assets/images/kailash_yatra/mansarovar.jpg" class="img-fluid rounded shadow">
</div>

<div class="col-lg-6">
<h2>Mansarovar</h2>
<p>
Located at an altitude of 15,100 feet between the Main Kailash mountain range and the Gurlamandhata mountain range in Tibet, Mansarovar is a very sacred pilgrimage site for Hindus. This sacred lake, which has unparalleled natural beauty, has the roots of the Sutlej, Laj, Indus, Brahmaputra and Karnali rivers. It is also believed that the Ganges river originates from here. It is a Hindu's aspiration to attain virtue by bathing in the crystal clear water of the mind.
</p>
</div>

</div>


<!-- Ashtapada -->

<div class="row align-items-center mb-5">

<div class="col-lg-6">
<img src="assets/images/kailash_yatra/ashtapada.jpg" class="img-fluid rounded shadow">
</div>

<div class="col-lg-6">
<h2>Ashtapada</h2>
<p>
Kailash is also considered a holy place among Jains and they consider it as Ashtapada Tirtha. Gautam Swami asked Lord Mahavir, why is my salvation not happening to me? Then Lord Mahavir said that by visiting Ashtapada or touching Ashtapada, the soul can attain salvation in this very birth. According to history, Gautam Swami was the first to visit Ashtapada, inspired by the teachings of Lord Mahavir. The first Tirthankara was Lord Adinath, who attained Nirvana at Ashtapada. According to Jain scriptures, by visiting Ashtapada, sins are destroyed and virtue arises. And the pilgrim is freed from the cycle of births and becomes a seeker of salvation.
</p>
</div>

</div>

</div>
</section>
<section class="section bg-light">

<div class="container">

<h2 class="section-title text-center mb-5">Tour Packages</h2>

<div class="row">

<!-- PACKAGE 1 -->

<div class="col-lg-6 mb-4">

<div class="package-card">

<h4>Overland Tour Ex-Kathmandu</h4>
<p class="package-days">13 Night - 14 Days</p>

<div class="package-details">

<ul>

<li><b>Day 01</b> Fly to Kathmandu (1300m). Group shall be met at the airport and transfer provided to Hotel.</li>

<li><b>Day 02</b> Darshan Of Pashupatinath Temple & Sleeping Vishnu at Budhanilkantha.</li>

<li><b>Day 03</b> Drive from Kathmandu to Timure by AC Coach.</li>

<li><b>Day 04</b> Cross over to China border and drive to Kerung.</li>

<li><b>Day 05</b> Drive to Saga.</li>

<li><b>Day 06</b> Acclimatization at Saga.</li>

<li><b>Day 07</b> Drive to Lake Manasarovar with Parikrama of the lake.</li>

<li><b>Day 08</b> Morning pooja at Lake Manasarovar. Drive to Darchen.</li>

<li><b>Day 09</b> Drive to Yam Dwar and trek to Diraphuk.</li>

<li><b>Day 10</b> Trek to Zuthulphuk.</li>

<li><b>Day 11</b> End Kailash Kora and drive to Saga.</li>

<li><b>Day 12</b> Drive to Keyrong.</li>

<li><b>Day 13</b> Cross over to Nepal side and drive to Kathmandu.</li>

<li><b>Day 14</b> Transfer to airport for final journey back home.</li>

</ul>

</div>

<a href="contact.php" class="btn btn-success btn-block mt-3">Book Now</a>

</div>

</div>



<!-- PACKAGE 2 -->

<div class="col-lg-6 mb-4">

<div class="package-card">

<h4>Fly in Fly out Ex Lucknow</h4>
<p class="package-days">09 Days</p>

<div class="package-details">

<ul>

<li><b>Day 01</b> Drive by surface from Lucknow – Nepalgunj (5–6 hrs). Arrive and check in hotel.</li>

<li><b>Day 02</b> Early morning flight to Simikot. Spend day acclimatizing.</li>

<li><b>Day 03</b> Helicopter to Hilsa and proceed to Purang.</li>

<li><b>Day 04</b> Drive to Lake Manasarovar with Parikrama of the lake.</li>

<li><b>Day 05</b> Morning pooja at Lake Manasarovar and drive to Darchen.</li>

<li><b>Day 06</b> Trek to Dirapuk.</li>

<li><b>Day 07</b> Trek to Zhuthulpuk.</li>

<li><b>Day 08</b> End Kailash Kora and return to Purang.</li>

<li><b>Day 09</b> Return via Hilsa to Lucknow Airport.</li>

</ul>

</div>

<a href="contact.php" class="btn btn-success btn-block mt-3">Book Now</a>

</div>

</div>



<!-- PACKAGE 3 -->

<div class="col-lg-6 mb-4">

<div class="package-card">

<h4>Fly in Fly out Ex Kathmandu</h4>
<p class="package-days">11 Days</p>

<div class="package-details">

<ul>

<li><b>Day 01</b> Fly to Kathmandu and transfer to hotel.</li>

<li><b>Day 02</b> Darshan of Pashupatinath Temple & Sleeping Vishnu at Budhanilkantha. Later fly to Nepalgunj.</li>

<li><b>Day 03</b> Flight to Simikot and acclimatization.</li>

<li><b>Day 04</b> Helicopter to Hilsa and proceed to Purang.</li>

<li><b>Day 05</b> Drive to Lake Manasarovar with Parikrama.</li>

<li><b>Day 06</b> Morning pooja and drive to Darchen.</li>

<li><b>Day 07</b> Trek to Dirapuk.</li>

<li><b>Day 08</b> Trek to Zhuthulpuk.</li>

<li><b>Day 09</b> End Kailash Kora and return to Purang.</li>

<li><b>Day 10</b> Fly to Nepalgunj and Kathmandu.</li>

<li><b>Day 11</b> Transfer to airport.</li>

</ul>

</div>

<a href="contact.php" class="btn btn-success btn-block mt-3">Book Now</a>

</div>

</div>



<!-- PACKAGE 4 -->

<div class="col-lg-6 mb-4">

<div class="package-card">

<h4>Fly in Drive out – Lhasa</h4>
<p class="package-days">13 Night - 14 Days</p>

<div class="package-details">

<ul>

<li><b>Day 01</b> Arrival in Kathmandu and transfer to hotel.</li>

<li><b>Day 02</b> Kathmandu sightseeing – Pashupatinath, Boudhanath & Budhanilkantha.</li>

<li><b>Day 03</b> Flight to Lhasa and transfer to hotel.</li>

<li><b>Day 04</b> Lhasa sightseeing – Potala Palace, Jokhang Temple & Barkhor Square.</li>

<li><b>Day 05</b> Drive to Shigatse via Yamdruk Tso.</li>

<li><b>Day 06</b> Drive to Saga.</li>

<li><b>Day 07</b> Drive to Chiu Gompa.</li>

<li><b>Day 08</b> Holy bath & pooja at Lake Manasarovar and drive to Darchen.</li>

<li><b>Day 09</b> Trek to Diraphuk.</li>

<li><b>Day 10</b> Trek via Dolma La Pass to Zhuthulpuk.</li>

<li><b>Day 11</b> Return to Saga.</li>

<li><b>Day 12</b> Drive to Nepal border.</li>

<li><b>Day 13</b> Drive to Kathmandu.</li>

<li><b>Day 14</b> Departure.</li>

</ul>

</div>

<a href="contact.php" class="btn btn-success btn-block mt-3">Book Now</a>

</div>

</div>


</div>

</div>

</section>

<!-- SERVICES INCLUDED -->
<section class="section bg-light">

<div class="container">

<h2 class="section-title text-center mb-5">Services Included</h2>

<div class="row">

<!-- Overland Package -->

<div class="col-lg-6 mb-4">

<div class="service-box">

<h4>Overland Ex Kathmandu :</h4>

<ul>

<li>Arrival / Departure Transfers by AC Coach.</li>

<li>3 Nights : Twin Sharing Accommodation at Hotel Hyatt / Yak and Yeti / Soaltee or Similar with Full Board Meals.</li>

<li>Sightseeing Tours with Monumental entrance fees.</li>

<li>Kathmandu / Timure / Kathmandu by AC Bus.</li>

<li>Luxury Bus on Tibet Side.</li>

<li>One Support Truck.</li>

<li>Best Available accommodation at Kerung, Saga, Lake Manasarovar, Darchen, Dirapuk and Zhuthulpuk during Kailash Sojourn.</li>

<li>Full Board Vegetarian Meals.</li>

<li>Complimentary 2 Bottle Mineral Water per day.</li>

<li>English Speaking Tibetan Guide.</li>

<li>One Team Leader & Experienced Support Staff.</li>

<li>All Permits.</li>

<li>Tibet / China Visa Fee.</li>

</ul>

</div>

</div>



<!-- Fly In Fly Out Package -->

<div class="col-lg-6 mb-4">

<div class="service-box">

<h4>Fly in Fly Out Ex Kathmandu / Lucknow :</h4>

<ul>

<li>Arrival / Departure Transfers by AC Coach.</li>

<li>2 Nights : Twin Sharing Accommodation at Hotel Hyatt/Yak & Yeti / Soaltee or Similar with Full Board Meals at Kathmandu.</li>

<li>1 Nights : Twin Sharing Accommodation at Soaltee Westin with Half Board at Nepalgunj.</li>

<li>Sightseeing Tours with Monumental entrance fees.</li>

<li>Transfers by AC Bus.</li>

<li>Luxury Bus on Tibet Side.</li>

<li>One Support Truck.</li>

<li>Best Available accommodation at Simikot / Hilsa, Taklakot, Lake Manasarovar, Darchen, Dirapuk and Zhuthulpuk during Kailash Sojourn.</li>

<li>Full Board Vegetarian Meals.</li>

<li>Complimentary 2 Bottle Mineral Water per day.</li>

<li>English Speaking Tibetan Guide.</li>

<li>One Team Leader & Experienced Support Staff.</li>

<li>All Permits.</li>

<li>Tibet / China Visa Fee.</li>

</ul>

</div>

</div>

</div>

</div>

</section>


<!-- GOODIE BAGS -->
<section class="section bg-light">

<div class="container">

<h2 class="section-title">Complimentary Goodie Bags</h2>

<div class="row">

<div class="col-md-4 mb-4">
<div class="info-card">

<h5>Duffel Bag</h5>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="info-card">

<h5>Day Pack</h5>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="info-card">

<h5>Dawn Jacket</h5>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="info-card">

<h5>Cap & Much More..</h5>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="info-card">

<h5>Poncho</h5>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="info-card">
<h5>Sling Bag</h5>
</div>
</div>

</div>

</div>

</section>

<section class="section bg-light">

<div class="container">

<h2 class="section-title text-center mb-5">Service Excludes</h2>

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="service-box">

<ul class="exclude-list">

<li>Travel Insurance.</li>

<li>Extra Nights in Tibetan Lodges and Kathmandu Hotels. (Except Mentioned in Itinerary)</li>

<li>Evacuation Cost in the event of emergency.</li>

<li>Cost of Hiring Horse / Pony / Porter during the 3 days Kailash Parikrama.</li>

<li>Expenses of Personal Nature such as Phone call, Laundry etc.</li>

<li>Any additional cost due to natural calamities and unforeseen circumstances such as landslides, road blockage, etc.</li>

</ul>

</div>

</div>

</div>

</div>

</section>
<section class="note-section">
<div class="container text-center">



<h2 class="section-title text-center mb-5">Please Note</h2>


<p class="note-text">
Any change or increment in the tour cost from Tibet (China), Nepal for the season will be applicable and the difference amount will be payable.
</p>

</div>
</section>
<!-- IMAGE MODAL -->
<div id="galleryModal" class="gallery-modal">
  <span class="close-modal">&times;</span>
  <img class="modal-content" id="modalImg">
</div>

<div id="footer-placeholder"></div>
 <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
   <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.4.5.2.min.js"></script>
    <script src="assets/js/jquery.easing.min.js"></script>
    <script src="assets/js/scrolling-nav.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
<script>

async function loadFooter(){
const res = await fetch("footer.html");
const data = await res.text();
document.getElementById("footer-placeholder").innerHTML=data;
}

loadFooter();

</script>
<script>
const modal = document.getElementById("galleryModal");
const modalImg = document.getElementById("modalImg");

// Click on image
document.querySelectorAll(".gallery img").forEach(img=>{
  img.addEventListener("click", function(){
    modal.style.display = "block";
    modalImg.src = this.src;
  });
});

// Close modal
document.querySelector(".close-modal").onclick = function(){
  modal.style.display = "none";
};

// Close on outside click
modal.onclick = function(e){
  if(e.target === modal){
    modal.style.display = "none";
  }
};
</script>
</body>
</html>