<?php
require_once 'includes/functions.php';
require_once 'includes/config.php';
require_once 'includes/db.php';

$page = 'contact';

$sliders = $db->select(
    "SELECT image_url FROM page_sliders WHERE page_name = :page ORDER BY id ASC",
    ['page' => $page]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
      <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Your existing CSS (not included as per your instruction) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="shortcut icon" href="assets/images/Dreamscap_Logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
  

 .page-header {
  position: relative;
  height: 600px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--white);
  text-align: center;
}
  .slider-container {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
}

.slider-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
}

.slider-image.active {
  opacity: 1;
}
      .page-header1 {
  position: relative;
  height: 700px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--white);
  text-align: center;
}

    </style>
    <style>
   .contact-info-box {
    border-radius: 12px;
    background: #fff;
    height: 100%;
    min-height: 180px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}

.contact-info-box i {
    font-size: 32px;
    color: #eec41e;
}

.contact-info-box h5 {
    margin-top: 12px;
    font-weight: 600;
}

.contact-info-box p {
    font-size: 14px;
    margin-bottom: 0;
}

/***** PERFECT TEXT CENTER ALIGN FIX *****/
.single_form input,
.single_form select {
    height: 60px;              /* same visual height */
    line-height: 60px;         /* MATCH font to box height */
    font-size: 16px;
    padding-top: 0;
    padding-bottom: 0;
}

.single_form textarea {
    line-height: 1.6;
    font-size: 16px;
    padding: 15px 20px;
}
.contact-link {
    color: #333;
    text-decoration: none;
    font-weight: 500;
}

/*.contact-link:hover {*/
/*    color: #eec41e;*/
/*    text-decoration: underline;*/
/*}*/

    </style>
</head>
<body>
        <section class="page-header">
    <?php include 'navbar.html'; ?>

    <div class="slider-container">
        <?php if(!empty($sliders)): ?>
            <?php foreach ($sliders as $index => $slide): ?>
                <div class="slider-image <?= $index === 0 ? 'active' : '' ?>"
                     style="background-image: url('<?= BASE_URL.'/'.$slide['image_url'] ?>');">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Fallback image if no slider found -->
            <div class="slider-image active"
                 style="background-image: url('assets/images/default-banner.jpg');">
            </div>
        <?php endif; ?>
    </div>
</section>
    <section id="contact" class="contact_area pt-130 pb-70">
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section_title text-center pb-25">
                        <h2 class="section-title" id="team-title">
                            Get In <span>Touch</span>
                        </h2>
                        <p>We’d love to hear from you! Whether you have questions, need assistance, or just want to share your thoughts, feel free to reach out. We’re here to help make your journey as smooth as possible.</p>
                    </div>
                </div>
            </div>
            <!--<div class="contact_form">-->
            <!--    <form id="contact-form">-->
            <!--        <div class="row">-->
            <!--            <div class="col-lg-6">-->
            <!--                <div class="single_form">-->
            <!--                    <input type="text" name="name" id="name" placeholder="Name">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-6">-->
            <!--                <div class="single_form">-->
            <!--                    <input type="text" name="phone" id="phone" placeholder="Phone">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-6">-->
            <!--                <div class="single_form">-->
            <!--                    <input type="email" name="email" id="email" placeholder="Email">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-6">-->
            <!--                <div class="single_form">-->
            <!--                    <select id="country" name="country">-->
            <!--                        <option value="0" selected disabled>Select Trip</option>-->
            <!--                        <option value="1">Trip 1</option>-->
            <!--                        <option value="2">Trip 2</option>-->
            <!--                        <option value="3">Trip 3</option>-->
            <!--                        <option value="4">Trip 4</option>-->
            <!--                        <option value="5">Trip 5</option>-->
            <!--                    </select>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-12">-->
            <!--                <div class="single_form">-->
            <!--                    <textarea name="message" id="message" placeholder="Message"></textarea>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-12">-->
            <!--                <div class="single_form">-->
            <!--                    <button type="submit" class="main-btn">Send Message</button>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--        <p class="form-message pt-30"></p>-->
            <!--    </form>-->
            <!--</div>-->
            <div class="row mt-5">

    <!-- LEFT SIDE : CONTACT DETAILS -->
    <div class="col-lg-5 mb-4">

       <div class="row">

    <!-- PHONE + EMAIL IN ONE ROW -->
   <div class="col-md-6 mb-4">
    <div class="contact-info-box text-center p-4">
        <i class="lni lni-phone"></i>
        <h5 class="mt-3">Phone</h5>

        <p>
            <a href="tel:+919227153577" class="contact-link">
                +91 92271 53577
            </a><br>
            <a href="tel:+919825122477" class="contact-link">
                +91 98251 22477
            </a>
        </p>
    </div>
</div>

  <div class="col-md-6 mb-4">
    <div class="contact-info-box text-center p-4">
        <i class="lni lni-envelope"></i>
        <h5 class="mt-3">Email</h5>

        <p style="font-size:11px">
            <a href="mailto:info@dreamscapeholidayss.com" class="contact-link">
                info@dreamscapeholidayss.com
            </a>
        </p>
    </div>
</div>


    <!-- ADDRESS (FULL WIDTH) -->
    <div class="col-md-12 mb-4">
        <div class="contact-info-box text-center p-4">
            <i class="lni lni-map-marker"></i>
            <h5 class="mt-3">Address</h5>
            <p>
                310, Western Business Park <br>Vesu Cross Road, Gujarat 395007
            </p>
        </div>
    </div>

    <!-- MAP (FULL WIDTH BELOW ADDRESS) -->
    <div class="col-md-12">
       <iframe
  src="https://www.google.com/maps?q=Dreamscape%20Holidayss,%20310,%20Western%20Business%20Park,%20Vesu%20Cross%20Road,%20Gujarat%20395007&output=embed"
  width="100%"
  height="220"
  style="border-radius:10px;border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

    </div>

</div>

    </div>

    <!-- RIGHT SIDE : CONTACT FORM -->
    <div class="col-lg-7">
        <div class="contact_form">
            <form id="contact-form">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="single_form">
                            <input type="text" name="name" id="name" placeholder="Name">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="single_form">
                            <input type="text" name="phone" id="phone" placeholder="Phone">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="single_form">
                            <input type="email" name="email" id="email" placeholder="Email">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="single_form">
                            <select id="country" name="country">
                                <option value="0" selected disabled>Select Trip</option>
                                <option value="1">Trip 1</option>
                                <option value="2">Trip 2</option>
                                <option value="3">Trip 3</option>
                                <option value="4">Trip 4</option>
                                <option value="5">Trip 5</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="single_form">
                            <textarea name="message" id="message" placeholder="Message"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="single_form">
                            <button type="submit" class="main-btn">Send Message</button>
                        </div>
                    </div>
                </div>
                <p class="form-message pt-30"></p>
            </form>
        </div>
    </div>

</div>

        </div>
    </section>
    
        <div id="footer-placeholder"></div>

        <script>
  // Using async/await to fetch the footer and inject it into the placeholder
  async function loadFooter() {
    try {
      const response = await fetch('footer.html');
      const footerContent = await response.text();
      document.getElementById('footer-placeholder').innerHTML = footerContent;
    } catch (error) {
      console.error('Error loading the footer:', error);
    }
  }

  // Call the function to load the footer
  loadFooter();
</script>

  <script>
$(document).ready(function () {
    $('#contact-form').submit(function (e) {
        e.preventDefault();

        // Basic validations
        const name = $('#name').val().trim();
        const phone = $('#phone').val().trim();
        const email = $('#email').val().trim();
        const country = $('#country').val();
        const message = $('#message').val().trim();

        // Validation flags
        let isValid = true;
        let errorMessage = '';

        // Phone validation: only digits and length = 10
        const phoneRegex = /^[0-9]{10}$/;
        if (!phoneRegex.test(phone)) {
            isValid = false;
            errorMessage += 'Please enter a valid 10-digit phone number.<br>';
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            isValid = false;
            errorMessage += 'Please enter a valid email address.<br>';
        }

        // Optional: validate name, message, and trip selection
        if (name === '') {
            isValid = false;
            errorMessage += 'Name is required.<br>';
        }

        if (country === null) {
            isValid = false;
            errorMessage += 'Please select a trip.<br>';
        }

        if (message === '') {
            isValid = false;
            errorMessage += 'Message cannot be empty.<br>';
        }

        if (!isValid) {
            $('.form-message').html('<div class="alert alert-danger">' + errorMessage + '</div>');
            return;
        }

        // If valid, proceed with AJAX
        $.ajax({
            url: 'submit_contact.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (response) {
                $('.form-message').html(response.success ?
                    '<div class="alert alert-success">' + response.message + '</div>' :
                    '<div class="alert alert-danger">' + response.message + '</div>');
                if (response.success) {
                    $('#contact-form')[0].reset();
                }
            },
            error: function () {
                $('.form-message').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
            }
        });
    });
});
</script>

    <!-- bannner image slider -->
    <script>
      // Image Slider for Page Header
function startImageSlider() {
  const images = document.querySelectorAll(".slider-image");
  let currentIndex = 0;

  function showNextImage() {
    images[currentIndex].classList.remove("active");
    currentIndex = (currentIndex + 1) % images.length;
    images[currentIndex].classList.add("active");
  }

  // Initial image
  images[currentIndex].classList.add("active");

  // Change image every 1.5 seconds
  setInterval(showNextImage, 1500);
}

// Start the slider when the DOM is loaded
startImageSlider();
    </script>

    <!-- banner image slider end -->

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
</body>
</html>