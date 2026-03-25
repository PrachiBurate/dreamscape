<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
session_start();



$page = 'reviews';

$sliders = $db->select(
    "SELECT image_url FROM page_sliders WHERE page_name = :page ORDER BY id ASC",
    ['page' => $page]
);

$_SESSION['feedback_success'] = true;



if (isset($_POST['submit_feedback'])) {

    $name    = !empty($_POST['name']) ? trim($_POST['name']) : '';
    $email   = !empty($_POST['email']) ? trim($_POST['email']) : NULL;
    $contact = !empty($_POST['contact']) ? trim($_POST['contact']) : NULL;
    $message = !empty($_POST['message']) ? trim($_POST['message']) : '';

    if ($name !== '' && $message !== '') {

        $sql = "
            INSERT INTO testimonials 
            (name, email, contact, message, image, created_at)
            VALUES (
                '".addslashes($name)."',
                ".($email ? "'".addslashes($email)."'" : "NULL").",
                ".($contact ? "'".addslashes($contact)."'" : "NULL").",
                '".addslashes($message)."',
                NULL,
                NOW()
            )
        ";

        $db->query($sql);

        $_SESSION['feedback_success'] = true;
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
}



?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dreamscape</title>
    <!-- Font Awesome -->
    <link
      rel="shortcut icon"
      href="assets/images/Dreamscap_Logo.png"
      type="image/png"
    />
    
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="assets/css/animate.css" />
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <!-- Line Icons CSS -->
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css" />
    <!-- Default CSS -->
    <link rel="stylesheet" href="assets/css/default.css" />
    <!-- Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <!-- GSAP for advanced animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/ScrollTrigger.min.js"></script>
    <!-- Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
      .back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background-color: #eec41e; /* #3498db */
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    text-decoration: none;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
}

.back-to-top.show {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background-color: #eec41e; /* #5dade2 */
    transform: translateY(-5px);
}

        html, body {
  overflow-x: hidden;

}
      /* Base Styles */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      :root {
        --primary: #2c3e50;
        --primary-light: #34495e;
        --secondary: #3498db;
        --secondary-light: #5dade2;
        --accent: #1abc9c;
        --text-dark: #2c3e50;
        --text-light: #7f8c8d;
        --white: #ffffff;
        --light-bg: #f8f9fa;
        --dark-shadow: rgba(0, 0, 0, 0.1);
      }

      body {
        font-family: "Poppins", sans-serif;
        color: var(--text-dark);
        background-color: var(--light-bg);
        overflow-x: hidden;
      }

      .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 5;
      }

      /* Page Header Styles */
      
      .page-header {
  position: relative;
  height: 700px;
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

  
    </style>
    <style>
           .testimonial-item p {
            max-height: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
        }

        #testimonials {
            padding: 60px 0;
            text-align: center;
            position: relative;
            color: #fff;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 60vh;
        }

        #testimonials::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        #testimonials .container {
            position: relative;
            z-index: 2;
        }

        #testimonials .section-header {
            margin-bottom: 40px;
        }

        #testimonials .testimonial-item {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        #testimonials .testimonial-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid #eec41e;
            margin-bottom: 15px;
            object-fit: cover;
        }

        #testimonials h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 5px 0;
            color: #eec41e;
        }

        #testimonials h4 {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 15px;
        }

        #testimonials p {
            font-size: 16px;
            font-style: italic;
            color: #eee;
            margin-bottom: 15px;
        }

        .swiper-pagination {
            margin-top: 15px;
            position: relative !important;
            bottom: 0 !important;
        }

        .swiper-pagination-bullet {
            background: #bbb;
            opacity: 0.7;
        }

        .swiper-pagination-bullet-active {
            background: #fdac00;
            opacity: 1;
        }
   .section-title span {
            display: inline-block;
            padding: 0;
            transition: transform 0.3s ease;
        }

        .section-title span:hover {
            transform: translateY(-8px);
        }
.page-header {
    position: relative;
}

.page-heading {
    position: absolute;
    top: 120%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    z-index: 10;
    color: #fff;
}

.page-heading h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 10px;
}

    </style>
    <style>
        .feedback-section {
  padding: 80px 0;
  background: #ffffff;
  text-align: center;
}

.feedback-form {
  max-width: 700px;
  margin: 40px auto 0;
}

.feedback-form input,
.feedback-form textarea {
  width: 100%;
  padding: 14px 16px;
  margin-bottom: 20px;
  border-radius: 6px;
  border: 1px solid #ddd;
  font-size: 14px;
}

.feedback-form input:focus,
.feedback-form textarea:focus {
  outline: none;
  border-color: #eec41e;
}

.feedback-form button {
  background: #eec41e;
  color: #000;
  padding: 12px 40px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

.feedback-form button:hover {
  background: #d4ae1b;
}
.feedback-success {
  max-width: 700px;
  margin: 0 auto 25px;
  padding: 14px 20px;
  border-radius: 6px;
  background: #eafaf1;
  color: #1e7e34;
  font-weight: 500;
  border: 1px solid #b7e4c7;
  display: flex;
  align-items: center;
  gap: 10px;
}

.feedback-success i {
  font-size: 20px;
  color: #28a745;
}

    </style>
  </head>

  <body>
    <!-- Page Header -->
    <!-- Page Header -->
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


  
  
      <?php
    try {
        $testimonials = $db->select("SELECT * FROM testimonials ORDER BY created_at DESC");
    } catch (Exception $e) {
        error_log("Error fetching testimonials: " . $e->getMessage());
        $testimonials = [];
    }
    ?>
 
    <section id="testimonials">
        <div class="container">
            <header class="section-header">
                <h2 class="section-title" id="testimonials-title">
                 Testimonials & reviews
                </h2>
            </header>
            <div class="swiper testimonial-swiper" role="region" aria-label="Testimonials Slider">
                <div class="swiper-wrapper">
                    <?php if (empty($testimonials)): ?>
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p style="color: black;">No testimonials available.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="<?= !empty($testimonial['image']) ? BASE_URL . '/Uploads/' . htmlspecialchars($testimonial['image']) : BASE_URL . '/assets/images/default-testimonial.jpg' ?>" class="testimonial-img" alt="<?= htmlspecialchars($testimonial['name']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>/assets/images/default-testimonial.jpg'">
                                    <h3><?= htmlspecialchars($testimonial['name']) ?></h3>
                                    <p style="color: black;"><?= htmlspecialchars($testimonial['message']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- FEEDBACK FORM -->
<section class="feedback-section">
<?php if (!empty($_SESSION['feedback_success'])): ?>
  <div class="feedback-success">
    <i class="fa fa-check-circle"></i>
    Thank you for your feedback! We truly appreciate your time.
  </div>
  <?php unset($_SESSION['feedback_success']); ?>
<?php endif; ?>


  <div class="container">
    <h2 class="section-title">Give Your Feedback</h2>

    <form class="feedback-form" method="POST">
      <div class="row">
        <div class="col-md-6">
          <input type="text" name="name" placeholder="Your Name *" required>
        </div>
      <div class="col-md-6">
  <input 
    type="email" 
    name="email" 
    placeholder="Your Email *" 
    required
    title="Please enter a valid email address (example: name@example.com)"
  >
</div>

      <div class="col-md-12">
  <input 
    type="text" 
    name="contact" 
    placeholder="Contact Number *"
    required
    pattern="[6-9]{1}[0-9]{9}"
    maxlength="10"
    inputmode="numeric"
    title="Enter a valid 10-digit mobile number"
  >
</div>


        <div class="col-md-12">
          <textarea name="message" rows="5" placeholder="Your Feedback *" required></textarea>
        </div>
      </div>

      <button type="submit" name="submit_feedback">
        Submit Feedback
      </button>
    </form>
  </div>
</section>


         <div id="footer-placeholder"></div>

    <!-- Footer Section -->
    <!-- <section id="footer" class="footer_area">
      <div class="footer_widget pt-80 pb-130">
        <div class="container">
          <div class="row">
            <div class="col-lg-4 col-md-6 order-md-1 order-lg-1">
              <div class="footer_about mt-50">
                <a href="#"
                  ><img src="assets/images/Dreamscap_Logo.png" alt="logo"
                /></a>
                <p>
                  Lorem ipsum dolor sifsddt amet, conse tetur sadipscing elitr,
                  sed diam onumy eirmod tempor invidunt ut labore et dolore magna
                  aliquya.
                </p>
                <ul class="social">
                  <li>
                    <a class="social_1" href="javascript:void(0)"
                      ><i class="lni lni-facebook-original"></i
                    ></a>
                  </li>
                  <li>
                    <a class="social_2" href="javascript:void(0)"
                      ><i class="lni lni-twitter-original"></i
                    ></a>
                  </li>
                  <li>
                    <a class="social_3" href="javascript:void(0)"
                      ><i class="lni lni-instagram-original"></i
                    ></a>
                  </li>
                  <li>
                    <a class="social_4" href="javascript:void(0)"
                      ><i class="lni lni-linkedin-original"></i
                    ></a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-4 col-md-12 order-md-3 order-lg-2">
              <div class="footer_link_wrapper d-flex flex-wrap">
                <div class="footer_link mt-45">
                  <h4 class="footer_title">Quick Link</h4>
                  <ul class="link">
                    <li class="nav-item active">
                      <a class="page-scroll" href="/index.html">Home</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#packges">Packages</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#testimonials"
                        >Testimonials</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#contact">Contact</a>
                    </li>
                  </ul>
                </div>
                <div class="footer_link mt-45">
                  <h4 class="footer_title">Support</h4>
                  <ul class="link">
                    <li><a href="javascript:void(0)">Customer Support</a></li>
                    <li><a href="javascript:void(0)">Privacy & Policy</a></li>
                    <li><a href="javascript:void(0)">Terms & Condition</a></li>
                    <li><a href="javascript:void(0)">Forum</a></li>
                    <li><a href="javascript:void(0)">Tour Guide</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 order-md-2 order-lg-3">
              <div class="footer_subscribe mt-45">
                <h4 class="footer_title">Subscribe Newsletter</h4>
                <p>
                  Lorem ipsum dolor sit amet, consetetur sadip scing elitr, sed
                  diam.
                </p>
                <div class="subscribe_form">
                  <form action="#">
                    <input type="text" placeholder="Enter email" />
                    <button><i class="lni lni-arrow-right"></i></button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <p class="text-center mt-90">
            Designed and Developed by
            <a href="https://www.bemotion.in/">Bemotion</a>
          </p>
        </div>
      </div>
    </section> -->
     <!--====== BACK TOP TOP PART START ======-->

     <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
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


     <!--====== BACK TOP TOP PART ENDS ======-->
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
      

        // back to top

window.addEventListener("scroll", function () {
    const backToTop = document.querySelector(".back-to-top");
    if (window.scrollY > 300) {
        backToTop.classList.add("show");
    } else {
        backToTop.classList.remove("show");
    }
});

document.querySelector(".back-to-top").addEventListener("click", function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
});
// back to top end


      document.addEventListener("DOMContentLoaded", function () {
        // Register GSAP ScrollTrigger plugin
        gsap.registerPlugin(ScrollTrigger);

        // Page Header Animations
        gsap.from(".page-header-content h1", {
          opacity: 0,
          y: 30,
          duration: 0.8,
          delay: 0.3,
          ease: "power2.out",
        });

        gsap.from(".page-header-content p", {
          opacity: 0,
          y: 30,
          duration: 0.8,
          delay: 0.5,
          ease: "power2.out",
        });

        gsap.from(".breadcrumb-nav", {
          opacity: 0,
          y: 20,
          duration: 0.8,
          delay: 0.7,
          ease: "power2.out",
        });

        // About Intro Animations
        gsap.to("#image-wrapper", {
          rotateY: "3deg",
          rotateX: "3deg",
          duration: 1,
          scrollTrigger: {
            trigger: ".about-intro",
            start: "top 80%",
          },
        });

        gsap.to("#about-main-image", {
          opacity: 1,
          y: 0,
          duration: 1,
          scrollTrigger: {
            trigger: ".about-intro",
            start: "top 80%",
          },
          onComplete: function () {
            gsap.to(".image-shine", {
              opacity: 0.5,
              duration: 0.5,
            });
            setInterval(function () {
              gsap.fromTo(
                ".image-shine",
                {
                  top: "-100%",
                  left: "-100%",
                  opacity: 0.5,
                },
                {
                  top: "100%",
                  left: "100%",
                  duration: 1.5,
                  ease: "power2.out",
                }
              );
            }, 5000);
          },
        });

        gsap.to(".decoration-1", {
          x: -10,
          y: -10,
          duration: 5,
          repeat: -1,
          yoyo: true,
          ease: "sine.inOut",
        });

        gsap.to(".decoration-2", {
          x: 10,
          y: 10,
          duration: 5,
          repeat: -1,
          yoyo: true,
          ease: "sine.inOut",
          delay: 1,
        });

        gsap.to("#intro-subtitle", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.2,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-text-1", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.4,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-text-2", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.6,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-features", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.8,
          scrollTrigger: {
            trigger: ".about-features",
            start: "top 90%",
          },
        });

        // Experience Section Animations
        gsap.to("#exp-subtitle, #skill-subtitle", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          scrollTrigger: {
            trigger: ".about-experience",
            start: "top 80%",
          },
        });

        gsap.to("#exp-title, #skill-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.2,
          scrollTrigger: {
            trigger: ".about-experience",
            start: "top 80%",
          },
        });

        const statItems = ["#stat-1", "#stat-2", "#stat-3", "#stat-4"];
        statItems.forEach((item, index) => {
          gsap.to(item, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: 0.2 * index,
            scrollTrigger: {
              trigger: ".stats-grid",
              start: "top 80%",
            },
          });
        });

        function animateCounter(counter) {
          const target = parseInt(counter.getAttribute("data-count"));
          const duration = 2;
          gsap.to(counter, {
            textContent: target,
            duration: duration,
            ease: "power1.inOut",
            snap: { textContent: 1 },
            scrollTrigger: {
              trigger: counter.closest(".stat-item"),
              start: "top 80%",
            },
          });
        }

        document.querySelectorAll(".counter").forEach((counter) => {
          animateCounter(counter);
        });

        const progressItems = [
          "#progress-1",
          "#progress-2",
          "#progress-3",
          "#progress-4",
        ];
        progressItems.forEach((item, index) => {
          const progressItem = document.querySelector(item);
          const progressFill = progressItem.querySelector(".progress-fill");
          const targetWidth = progressFill.getAttribute("data-width");
          gsap.to(progressItem, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: 0.2 * index,
            scrollTrigger: {
              trigger: ".experience-progress",
              start: "top 80%",
            },
          });
          gsap.to(progressFill, {
            width: targetWidth + "%",
            duration: 1.5,
            delay: 0.5 + 0.2 * index,
            ease: "power2.out",
            scrollTrigger: {
              trigger: ".experience-progress",
              start: "top 80%",
            },
          });
        });

        // Team Section Animations
        gsap.to("#team-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.2,
          scrollTrigger: {
            trigger: ".team-section",
            start: "top 80%",
          },
        });

        gsap.to("#team-text", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.4,
          scrollTrigger: {
            trigger: ".team-section",
            start: "top 80%",
          },
        });

        gsap.to("#team-1", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.6,
          scrollTrigger: {
            trigger: ".team-grid",
            start: "top 80%",
          },
        });

        gsap.to("#team-2", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.8,
          scrollTrigger: {
            trigger: ".team-grid",
            start: "top 80%",
          },
        });

        // FAQ Section Animation
        gsap.to(".faq-section .section-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          scrollTrigger: {
            trigger: ".faq-section",
            start: "top 80%",
          },
        });

        // 3D Image Hover Effect
        const imageWrapper = document.querySelector(".about-main-image-wrapper");
        document.addEventListener("mousemove", function (e) {
          if (!isInViewport(imageWrapper)) return;
          const boundingRect = imageWrapper.getBoundingClientRect();
          const mouseX = e.clientX - boundingRect.left;
          const mouseY = e.clientY - boundingRect.top;
          const centerX = boundingRect.width / 2;
          const centerY = boundingRect.height / 2;
          const moveX = (mouseX - centerX) / 25;
          const moveY = (mouseY - centerY) / 25;
          gsap.to(imageWrapper, {
            rotateY: moveX,
            rotateX: -moveY,
            duration: 1,
            ease: "power3.out",
          });
        });

        document.addEventListener("mouseleave", function () {
          gsap.to(imageWrapper, {
            rotateY: 3,
            rotateX: 3,
            duration: 1,
            ease: "power3.out",
          });
        });

        function isInViewport(element) {
          const rect = element.getBoundingClientRect();
          return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <=
              (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <=
              (window.innerWidth || document.documentElement.clientWidth)
          );
        }

        const aboutMainImage = document.querySelector(".about-main-image");
        aboutMainImage.addEventListener("mouseenter", function () {
          gsap.to(this.querySelector("img"), {
            scale: 1,
            duration: 0.7,
            ease: "power2.out",
          });
          gsap.to(this.querySelector(".image-overlay"), {
            opacity: 1,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-border"), {
            opacity: 0.2,
            scale: 1,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-caption"), {
            transform: "translateY(-60px)",
            opacity: 1,
            duration: 0.5,
            ease: "power2.out",
          });
          gsap.fromTo(
            this.querySelector(".image-shine"),
            {
              top: "-100%",
              left: "-100%",
              opacity: 0.5,
            },
            {
              top: "100%",
              left: "100%",
              duration: 1.5,
              ease: "power2.out",
            }
          );
        });

        aboutMainImage.addEventListener("mouseleave", function () {
          gsap.to(this.querySelector("img"), {
            scale: 1.05,
            duration: 0.7,
            ease: "power2.out",
          });
          gsap.to(this.querySelector(".image-overlay"), {
            opacity: 0,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-border"), {
            opacity: 0,
            scale: 1.05,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-caption"), {
            transform: "translateY(0)",
            opacity: 0,
            duration: 0.5,
            ease: "power2.out",
          });
        });
      });

      // FAQ Section Script
      document.addEventListener("DOMContentLoaded", function () {
        const faqItems = document.querySelectorAll(".faq-section .faq-item");
        faqItems.forEach((item, index) => {
          item.style.setProperty("--item-index", index);
          const question = item.querySelector(".faq-question");
          const answer = item.querySelector(".faq-answer");
          question.addEventListener("click", function () {
            const isActive = item.classList.contains("active");
            faqItems.forEach((faq) => {
              const faqAnswer = faq.querySelector(".faq-answer");
              if (faq === item && isActive) {
                faq.classList.remove("active");
                faqAnswer.style.maxHeight = "0px";
              } else if (faq !== item) {
                faq.classList.remove("active");
                faqAnswer.style.maxHeight = "0px";
              }
            });
            if (!isActive) {
              item.classList.add("active");
              answer.style.maxHeight = answer.scrollHeight + "px";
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
 <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const testimonialSwiper = new Swiper('.testimonial-swiper', {
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                spaceBetween: 50,
                slidesPerView: 1,
            });
        });
    </script>
    <!-- banner image slider end -->
  </body>
</html>