    <!-- Footer Area -->
    <footer class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget about-widget">
                        <a href="<?= BASE_URL ?>" class="footer-logo">Dream<span>scape</span></a>
                        <p>Discover the world with Dreamscape. We provide the best travel experiences tailored to your needs.</p>
                        <ul class="social-links">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget">
                        <h4 class="widget-title">Quick Links</h4>
                        <ul class="links">
                            <li><a href="<?= BASE_URL ?>">Home</a></li>
                            <li><a href="<?= BASE_URL ?>/about.php">About Us</a></li>
                            <li><a href="<?= BASE_URL ?>/packages">Packages</a></li>
                            <li><a href="<?= BASE_URL ?>/contact.php">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="widget-title">Popular Destinations</h4>
                        <ul class="links">
                            <li><a href="#">Bali, Indonesia</a></li>
                            <li><a href="#">Paris, France</a></li>
                            <li><a href="#">Santorini, Greece</a></li>
                            <li><a href="#">Tokyo, Japan</a></li>
                            <li><a href="#">New York, USA</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="widget-title">Contact Info</h4>
                        <ul class="contact-info">
                            <li><i class="fas fa-map-marker-alt"></i> 123 Travel Street, City</li>
                            <li><i class="fas fa-phone"></i> +1-234-567-8910</li>
                            <li><i class="fas fa-envelope"></i> info@dreamscape.com</li>
                            <li><i class="fas fa-clock"></i> Mon-Fri: 9AM - 6PM</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="copyright">
                    <p>&copy; <?= date('Y') ?> Dreamscape. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Area End -->

    <!-- Chatbot -->
    <div id="chatbot-container" class="chatbot-container">
        <div class="chatbot-header">
            <h4>Dreamscape Support</h4>
            <button id="close-chatbot"><i class="fas fa-times"></i></button>
        </div>
        <div id="chatbot-messages" class="chatbot-messages">
            <div class="bot-message">Hello! How can I help you with your travel plans today?</div>
        </div>
        <div class="chatbot-input">
            <input type="text" id="user-message" placeholder="Type your message...">
            <button id="send-message"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
    <button id="open-chatbot" class="open-chatbot">
        <i class="fas fa-comments"></i>
    </button>

    <!-- Back to Top -->
    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.min.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Back to Top Button
        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                $('#backToTop').addClass('show');
            } else {
                $('#backToTop').removeClass('show');
            }
        });

        $('#backToTop').on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 500);
        });

        // Chatbot functionality
        $('#open-chatbot').on('click', function() {
            $('#chatbot-container').addClass('open');
        });

        $('#close-chatbot').on('click', function() {
            $('#chatbot-container').removeClass('open');
        });

        $('#send-message').on('click', sendMessage);
        $('#user-message').on('keypress', function(e) {
            if (e.which === 13) {
                sendMessage();
            }
        });

        function sendMessage() {
            var userMessage = $('#user-message').val();
            if (userMessage.trim() === '') return;

            // Add user message to chat
            $('#chatbot-messages').append('<div class="user-message">' + userMessage + '</div>');
            $('#user-message').val('');

            // Scroll to bottom
            $('#chatbot-messages').scrollTop($('#chatbot-messages')[0].scrollHeight);

            // Process with AJAX
            $.ajax({
                url: '<?= BASE_URL ?>/includes/chatbot.php',
                type: 'POST',
                data: {message: userMessage},
                success: function(response) {
                    // Add bot response
                    $('#chatbot-messages').append('<div class="bot-message">' + response + '</div>');
                    
                    // Scroll to bottom again
                    $('#chatbot-messages').scrollTop($('#chatbot-messages')[0].scrollHeight);
                }
            });
        }
    </script>
</body>
</html>