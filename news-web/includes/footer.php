<?php
// includes/footer.php
?>

<footer>
    <div class="container">
        <div class="footer-grid">
            <!-- About Section -->
            <div class="footer-column">
                <h3 class="footer-title"><?php echo htmlspecialchars(SITE_NAME); ?></h3>
                <p class="footer-text">Your trusted source for the latest news and updates from around the world. Stay informed with <?php echo htmlspecialchars(SITE_NAME); ?>.</p>
                <p class="footer-text">Built with PHP, MySQL, and modern web technologies.</p>
            </div>

            <!-- Quick Links -->
            <div class="footer-column">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="admin/dashboard.php">Admin Dashboard</a></li>
                        <li><a href="admin/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="admin/login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="footer-column">
                <h3 class="footer-title">Follow Us</h3>
                <div class="social-links">
                    <a href="https://facebook.com" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Newsletter Signup -->
            <div class="footer-column">
                <h3 class="footer-title">Newsletter</h3>
                <p class="footer-text">Subscribe to get the latest news delivered to your inbox.</p>
                <form class="newsletter-form" action="subscribe.php" method="POST">
                    <input type="email" name="email" placeholder="Enter your email" required class="form-input">
                    <button type="submit" class="form-button">Subscribe</button>
                </form>
            </div>
        </div>

        <!-- Copyright and Back to Top -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(SITE_NAME); ?>. All rights reserved.</p>
            <button onclick="scrollToTop()" class="back-to-top">Back to Top <i class="fas fa-arrow-up"></i></button>
        </div>
    </div>

    <style>
        /* Footer Styles */
        footer {
            background: linear-gradient(135deg, #2a2d3e 0%, #1f2235 100%);
            color: #c0c6e0;
            padding: 3rem 0 2rem;
            margin-top: 3rem;
            font-size: 0.9rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column {
            padding: 0 1rem;
        }

        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 1rem;
            letter-spacing: 0.5px;
        }

        .footer-text {
            font-size: 0.85rem;
            line-height: 1.5;
            color: #a0a6c5;
            margin-bottom: 0.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #c0c6e0;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #6366f1;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-icon {
            color: #fff;
            font-size: 1.2rem;
            width: 2rem;
            height: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: #6366f1;
            transform: scale(1.1);
        }

        .newsletter-form {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .form-input {
            flex: 1;
            padding: 0.6rem;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            background: #fff;
            color: #333;
            transition: box-shadow 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .form-button {
            background: #6366f1;
            color: #fff;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-button:hover {
            background: #4f46e5;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            font-size: 0.85rem;
            color: #a0a6c5;
        }

        .back-to-top {
            background: none;
            border: none;
            color: #6366f1;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }

        .back-to-top:hover {
            color: #4f46e5;
        }

        .back-to-top i {
            font-size: 1rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }

            .newsletter-form {
                flex-direction: column;
            }

            .form-button {
                width: 100%;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 1rem;
            }
        }

        @media (max-width: 576px) {
            footer {
                padding: 2rem 0;
            }

            .footer-title {
                font-size: 1.1rem;
            }

            .footer-text {
                font-size: 0.8rem;
            }
        }
    </style>
</footer>

<script>
    // Scroll to top function
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

<script src="js/script.js"></script>
</body>
</html>

<?php