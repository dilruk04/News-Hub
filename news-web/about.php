<?php
// about.php - About Page
$page_title = "About Us";
include_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about <?php echo htmlspecialchars(SITE_NAME); ?> - Our mission, coverage, values, and contact information.">
    <title><?php echo htmlspecialchars($page_title . ' - ' . SITE_NAME); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f7fa;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Banner Section */
        .banner-section {
            position: relative;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.95) 0%, rgba(79, 70, 229, 0.95) 100%);
            text-align: center;
            padding: 2rem 0;
        }

        .banner-section h1 {
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }

        /* About Card */
        .about-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: 3rem auto;
            animation: fadeIn 0.5s ease-out;
        }

        .about-card h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1f2a44;
            margin-bottom: 1rem;
            position: relative;
        }

        .about-card h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #6366f1;
            margin-top: 0.5rem;
            border-radius: 2px;
        }

        .about-card p {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .about-card ul {
            list-style: none;
            margin-bottom: 2rem;
        }

        .about-card ul li {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 0.8rem;
            position: relative;
            padding-left: 1.5rem;
        }

        .about-card ul li::before {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #6366f1;
            position: absolute;
            left: 0;
            top: 0.2rem;
        }

        .about-card ul li strong {
            color: #1f2a44;
            font-weight: 600;
        }

        /* Contact Info */
        .contact-info {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 1.5rem;
        }

        .contact-info p {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 0.8rem;
        }

        .contact-info a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .contact-info a:hover {
            color: #4f46e5;
        }

        .contact-info a:focus {
            outline: none;
            color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .banner-section h1 {
                font-size: 2.5rem;
            }

            .about-card {
                padding: 2rem;
                max-width: 700px;
            }

            .about-card h2 {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 768px) {
            .banner-section {
                min-height: 250px;
            }

            .banner-section h1 {
                font-size: 2rem;
            }

            .about-card {
                padding: 1.5rem;
                max-width: 90%;
            }

            .about-card h2 {
                font-size: 1.4rem;
            }

            .about-card p,
            .about-card ul li,
            .contact-info p {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .banner-section h1 {
                font-size: 1.8rem;
            }

            .about-card {
                padding: 1.2rem;
            }

            .about-card h2 {
                font-size: 1.3rem;
            }

            .about-card p,
            .about-card ul li,
            .contact-info p {
                font-size: 0.85rem;
            }

            .contact-info {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include_once 'includes/header.php'; ?>

    <main>
        <section class="banner-section">
            <div class="container">
                <h1>About <?php echo htmlspecialchars(SITE_NAME); ?></h1>
            </div>
        </section>

        <div class="container">
            <section class="page-content">
                <article class="about-card">
                    <h2>Our Mission</h2>
                    <p>At <?php echo htmlspecialchars(SITE_NAME); ?>, we are committed to delivering accurate, timely, and comprehensive news coverage to keep you informed about the world around you. Our team of dedicated journalists and editors work around the clock to bring you the most important stories of the day.</p>
                    
                    <h2>What We Cover</h2>
                    <ul>
                        <li><strong>Technology:</strong> Latest innovations, gadgets, and digital trends</li>
                        <li><strong>Sports:</strong> Comprehensive coverage of local and international sports</li>
                        <li><strong>Politics:</strong> In-depth analysis of political developments</li>
                        <li><strong>Business:</strong> Financial news and market updates</li>
                    </ul>
                    
                    <h2>Our Values</h2>
                    <p>We believe in:</p>
                    <ul>
                        <li>Accuracy and fact-based reporting</li>
                        <li>Transparency in our editorial process</li>
                        <li>Serving our community with relevant news</li>
                        <li>Maintaining editorial independence</li>
                    </ul>
                    
                    <h2>Contact Information</h2>
                    <div class="contact-info">
                        <p>Have a story tip or feedback? We'd love to hear from you!</p>
                        <p><strong>Email:</strong> <a href="mailto:editor@newshub.com" aria-label="Email editor">editor@newshub.com</a></p>
                        <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                        <p><strong>Address:</strong> 123 News Street, Media City, MC 12345</p>
                    </div>
                </article>
            </section>
        </div>
    </main>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>