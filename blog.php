<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Initialize variables
$search_query = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
$post_id = isset($_GET['post_id']) ? (int)$_GET['post_id'] : null;
$error = null;

// Fetch blog posts
try {
    $sql = "SELECT * FROM blog_posts";
    $params = [];
    
    if ($category !== 'all') {
        $sql .= " WHERE category = :category";
        $params['category'] = $category;
    }
    
    if ($search_query) {
        $sql .= $category !== 'all' ? " AND" : " WHERE";
        $sql .= " (title LIKE :search OR content LIKE :search)";
        $params['search'] = "%$search_query%";
    }
    
    $sql .= " ORDER BY date DESC";
    error_log("Executing query: $sql with params: " . json_encode($params));
    $blog_posts = $db->select($sql, $params);
    
    // Log the fetched posts
    error_log("Fetched " . count($blog_posts) . " blog posts");
    foreach ($blog_posts as $post) {
        error_log("Post ID: {$post['id']}, Title: {$post['title']}, Date: {$post['date']}, Category: {$post['category']}");
    }
    
    $categories_sql = "SELECT DISTINCT category FROM blog_posts";
    $categories = array_column($db->select($categories_sql), 'category');
    $categories = array_merge(['all'], $categories);
    
    $current_post = null;
    if ($post_id) {
        $current_post = $db->selectOne("SELECT * FROM blog_posts WHERE id = :id", ['id' => $post_id]);
        if (!$current_post) {
            $error = "Post not found.";
        }
    }
} catch (Exception $e) {
    $error = "Failed to load blog posts: " . $e->getMessage();
    error_log($error);
    $blog_posts = [];
    $categories = ['all'];
}
?>

<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <title>Blog - Dreamscape</title>
    <meta name="description" content="Read the latest travel insights and stories from Dreamscape Holidays.">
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
        .image-placeholder {
            background: #f0f0f0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 14px;
            text-align: center;
        }

        /* Blog-specific styles */
        .blog_area {
            padding: 120px 0;
            height: auto;
            /* background-color: #f8f9fa; */
        }

        .blog-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        .blog-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            transition: all 0.4s ease;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .blog-card:hover {
            transform: translateY(-10px) rotateX(5deg);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .blog-image {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .blog-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.1);
        }

        .blog-category {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #EEC41E;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .blog-content {
            padding: 20px;
        }

        .blog-meta {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: #777;
            margin-bottom: 10px;
        }

        .blog-title {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .blog-card:hover .blog-title {
            color: #EEC41E;
        }

        .blog-excerpt {
            color: #666;
            font-size: 15px;
            margin-bottom: 15px;
            line-height: 1.6;
            height: 80px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .read-more {
            color: #2c3e50;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .read-more:hover {
            color: #EEC41E;
        }

        .blog-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .blog-search {
            position: relative;
            max-width: 300px;
            width: 100%;
        }

        .blog-search input {
            width: 100%;
            padding: 10px 40px 10px 15px;
            border-radius: 25px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .blog-search button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #2c3e50;
            cursor: pointer;
        }

        .blog-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .category-btn {
            padding: 8px 15px;
            border-radius: 20px;
            border: 1px solid #2c3e50;
            background: none;
            color: #2c3e50;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-btn.active, .category-btn:hover {
            background: #EEC41E;
            color: #2c3e50;
            border-color: #EEC41E;
        }

        .blog-post-section {
            padding: 120px 0;
            background: white;
        }

        .post-header {
            margin-bottom: 40px;
        }

        .back-button {
            color: #2c3e50;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            transition: color 0.3s ease;
        }

        .back-button:hover {
            color: #EEC41E;
        }

        .post-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .post-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }

        .post-content {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
        }

        .post-image {
            height: 400px;
            margin-bottom: 30px;
            overflow: hidden;
            border-radius: 10px;
        }

        .post-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .post-body {
            line-height: 1.8;
            font-size: 16px;
            color: #666;
        }

        .post-body h3 {
            font-size: 24px;
            color: #2c3e50;
            margin: 20px 0;
        }

        .post-body p {
            margin-bottom: 20px;
        }

        .post-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 30px 0;
        }

        .post-tag {
            background: #f8f9fa;
            color: #666;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 14px;
        }

        .post-author-bio {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 40px;
        }

        .post-author-bio img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-right: 20px;
        }

        .related-posts-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .related-post-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 250px;
            transition: all 0.4s ease;
        }

        .related-post-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .related-post-image {
            height: 150px;
            overflow: hidden;
        }

        .related-post-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .related-post-content {
            padding: 15px;
        }

        .related-post-title {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .related-post-card:hover .related-post-title {
            color: #EEC41E;
        }

        .related-post-date {
            font-size: 14px;
            color: #777;
        }

        .blog-cta {
            padding: 60px 0;
            background: #2c3e50;
            color: white;
            text-align: center;
        }

        .cta-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 20px auto 0;
            gap: 0;
        }

        .newsletter-form input {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 25px 0 0 25px;
            font-size: 14px;
        }

        .newsletter-form button {
            background: #EEC41E;
            color: #2c3e50;
            padding: 10px 20px;
            border: none;
            border-radius: 0 25px 25px 0;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .newsletter-form button:hover {
            background: #d4a91b;
        }

        .no-results {
            text-align: center;
            padding: 60px 0;
        }

        .no-results i {
            font-size: 48px;
            color: #EEC41E;
            margin-bottom: 20px;
        }

        @media (max-width: 767px) {
            .blog-grid {
                flex-direction: column;
                align-items: center;
            }

            .blog-card, .related-post-card {
                max-width: 100%;
            }

            .blog-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .blog-search {
                max-width: 100%;
            }

            .newsletter-form {
                flex-direction: column;
                gap: 10px;
            }

            .newsletter-form input {
                border-radius: 25px;
            }

            .newsletter-form button {
                border-radius: 25px;
            }

            .post-image {
                height: 250px;
            }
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
</head>
<body>
 <section class="page-header">
    <section class="page-header1">
        <?php include 'navbar.html'; ?>

           <div class="slider-container">
          <div class="slider-image active" style="background-image: url('assets/images/banner1.webp');"></div>
        <div class="slider-image" style="background-image: url('assets/images/banner2.jpg');"></div>
        <div class="slider-image" style="background-image: url('assets/images/banner3.webp');"></div>

      </div>
</section>
    <?php if ($error): ?>
        <div class="container text-center pt-30 pb-30">
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
                <p class="mt-2">Please try refreshing the page or contact support.</p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$current_post): ?>
        <section class="blog_area">
            <div class="container">
                <div class="blog-controls">
                    <div class="blog-search wow fadeInUp" data-wow-duration="1.3s" data-wow-delay="0.2s">
                        <form action="blog.php" method="GET">
                            <input type="text" name="search" placeholder="Search articles..." value="<?php echo htmlspecialchars($search_query); ?>">
                            <button type="submit"><i class="lni lni-search"></i></button>
                        </form>
                    </div>
                    <div class="blog-categories wow fadeInUp" data-wow-duration="1.3s" data-wow-delay="0.4s">
                        <?php foreach ($categories as $cat): ?>
                            <a href="blog.php?category=<?php echo urlencode($cat); ?>" class="category-btn <?php echo $category === $cat ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars(ucfirst($cat)); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="blog-grid">
                    <?php if (empty($blog_posts)): ?>
                        <div class="no-results">
                            <i class="lni lni-search"></i>
                            <h3>No articles found</h3>
                            <p>Try adjusting your search or filter to find what you're looking for.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($blog_posts as $index => $post): ?>
                            <div class="blog-card wow fadeInUp" data-wow-duration="1.3s" data-wow-delay="<?php echo ($index % 3) * 0.2; ?>s">
                                <div class="blog-image">
                                    <img src="<?php echo BASE_URL . '/' . htmlspecialchars($post['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($post['title']); ?>" 
                                         loading="lazy" 
                                         onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-blog.jpg'">
                                    <div class="blog-category"><?php echo htmlspecialchars($post['category']); ?></div>
                                </div>
                                <div class="blog-content">
                                    <div class="blog-meta">
                                        <span class="blog-date">
                                            <?php 
                                            $formatted_date = strtotime($post['date']) ? date('F j, Y', strtotime($post['date'])) : 'Unknown Date';
                                            echo $formatted_date;
                                            ?>
                                        </span>
                                        <span class="blog-author">by <?php echo htmlspecialchars($post['author_name']); ?></span>
                                    </div>
                                    <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                    <p class="blog-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                    <a href="blog.php?post_id=<?php echo $post['id']; ?>" class="read-more">Read More <i class="lni lni-arrow-right"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="blog-post-section">
            <div class="container">
                <div class="post-header">
                    <a href="blog.php" class="back-button"><i class="lni lni-arrow-left"></i> Back to Blog</a>
                    <div class="post-meta">
                        <div class="post-category"><?php echo htmlspecialchars($current_post['category']); ?></div>
                        <span class="post-date">
                            <i class="lni lni-calendar"></i> 
                            <?php 
                            $formatted_date = strtotime($current_post['date']) ? date('F j, Y', strtotime($current_post['date'])) : 'Unknown Date';
                            echo $formatted_date;
                            ?>
                        </span>
                        <span class="post-author">
                            <img src="<?php echo BASE_URL . '/' . htmlspecialchars($current_post['author_avatar']); ?>" 
                                 alt="<?php echo htmlspecialchars($current_post['author_name']); ?>" 
                                 class="author-avatar" 
                                 loading="lazy" 
                                 onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-author.jpg'">
                            <?php echo htmlspecialchars($current_post['author_name']); ?>
                        </span>
                    </div>
                </div>
                <div class="post-content">
                    <div class="post-image">
                        <img src="<?php echo BASE_URL . '/' . htmlspecialchars($current_post['image']); ?>" 
                             alt="<?php echo htmlspecialchars($current_post['title']); ?>" 
                             loading="lazy" 
                             onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-blog.jpg'">
                    </div>
                    <div class="post-body">
                        <?php echo $current_post['content']; ?>
                    </div>
                    <div class="post-tags">
                        <?php
                        $tags = explode(',', $current_post['tags']);
                        foreach ($tags as $tag):
                            if (trim($tag)):
                        ?>
                            <span class="post-tag">#<?php echo htmlspecialchars(trim($tag)); ?></span>
                        <?php endif; endforeach; ?>
                    </div>
                    <div class="post-author-bio">
                        <img src="<?php echo BASE_URL . '/' . htmlspecialchars($current_post['author_avatar']); ?>" 
                             alt="<?php echo htmlspecialchars($current_post['author_name']); ?>" 
                             loading="lazy" 
                             onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-author.jpg'">
                        <div>
                            <h4><?php echo htmlspecialchars($current_post['author_name']); ?></h4>
                            <p style="color: #EEC41E; font-weight: 600;"><?php echo htmlspecialchars($current_post['author_role']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="related-posts">
                    <h3 class="section-title">Related Posts</h3>
                    <div class="related-posts-grid">
                        <?php
                        $related_posts = array_filter($blog_posts, function($post) use ($current_post) {
                            return $post['id'] !== $current_post['id'] && $post['category'] === $current_post['category'];
                        });
                        $related_posts = array_slice($related_posts, 0, 3);
                        foreach ($related_posts as $post):
                        ?>
                            <div class="related-post-card" onclick="window.location.href='blog.php?post_id=<?php echo $post['id']; ?>'">
                                <div class="related-post-image">
                                    <img src="<?php echo BASE_URL . '/' . htmlspecialchars($post['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($post['title']); ?>" 
                                         loading="lazy" 
                                         onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-blog.jpg'">
                                </div>
                                <div class="related-post-content">
                                    <h4 class="related-post-title"><?php echo htmlspecialchars($post['title']); ?></h4>
                                    <span class="related-post-date">
                                        <?php 
                                        $formatted_date = strtotime($post['date']) ? date('F j, Y', strtotime($post['date'])) : 'Unknown Date';
                                        echo $formatted_date;
                                        ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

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
        // Smooth scroll to top on page load
        document.addEventListener('DOMContentLoaded', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
            const blogCards = document.querySelectorAll('.blog-card');
blogCards.forEach(card => {
    card.addEventListener('click', function(event) {
        // Prevent navigation if the "Read More" link is clicked
        if (event.target.closest('.read-more')) {
            return; // Let the link handle its own click event
        }
        // Find the "Read More" link within the card to get the post_id
        const readMoreLink = this.querySelector('.read-more');
        if (readMoreLink) {
            const href = readMoreLink.getAttribute('href');
            window.location.href = href; // Navigate to the blog post URL
        }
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
</body>
</html>