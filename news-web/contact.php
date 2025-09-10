<?php
// contact.php - Contact Page
$page_title = "Contact Us";
include_once 'includes/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $msg = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($msg)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $msg]);
            $message = 'Thank you for your message. We will get back to you soon!';
        } catch (PDOException $e) {
            $error = 'Error sending message. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact <?php echo htmlspecialchars(SITE_NAME); ?> - Send us your feedback, story tips, or inquiries.">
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
            min-height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.95) 0%, rgba(79, 70, 229, 0.95) 100%);
            text-align: center;
            padding: 2rem 0;
        }

        .banner-section h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }

        /* Page Content */
        .page-content {
            padding: 3rem 0;
        }

        /* Alerts */
        .alert {
            max-width: 600px;
            margin: 1.5rem auto;
            padding: 1rem;
            border-radius: 8px;
            font-size: 0.95rem;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Form */
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-out;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            text-align: left;
        }

        .form-group label {
            font-size: 0.95rem;
            font-weight: 500;
            color: #1f2a44;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-group label .required {
            color: #ec4899;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #333;
            background: #f9fafb;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .form-control:invalid:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.2);
        }

        .contact-form .btn {
            background: #6366f1;
            color: #fff;
            padding: 0.85rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            align-self: center;
        }

        .contact-form .btn:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .contact-form .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Contact Info */
        .contact-info {
            margin-top: 3rem;
        }

        .contact-info h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1f2a44;
            text-align: center;
            margin-bottom: 2rem;
        }

        .contact-info h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #6366f1;
            margin: 0.5rem auto;
            border-radius: 2px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .contact-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .contact-card i {
            font-size: 2rem;
            color: #6366f1;
            margin-bottom: 1rem;
        }

        .contact-card h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1f2a44;
            margin-bottom: 0.5rem;
        }

        .contact-card p {
            font-size: 0.9rem;
            color: #6b7280;
            margin: 0;
        }

        .contact-card a {
            color: #6366f1;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-card a:hover {
            color: #4f46e5;
        }

        .contact-card a:focus {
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
                font-size: 2.4rem;
            }

            .form-container {
                max-width: 500px;
            }

            .contact-grid {
                max-width: 700px;
            }
        }

        @media (max-width: 768px) {
            .banner-section {
                min-height: 200px;
            }

            .banner-section h1 {
                font-size: 2rem;
            }

            .page-content {
                padding: 2rem 0;
            }

            .form-container {
                padding: 1.5rem;
                max-width: 90%;
            }

            .contact-info h2 {
                font-size: 1.5rem;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .banner-section h1 {
                font-size: 1.8rem;
            }

            .page-content {
                padding: 1.5rem 0;
            }

            .form-container {
                padding: 1rem;
            }

            .contact-info h2 {
                font-size: 1.3rem;
            }

            .form-control {
                font-size: 0.9rem;
            }

            .contact-form .btn {
                font-size: 0.9rem;
                padding: 0.6rem 1.2rem;
            }

            .contact-card i {
                font-size: 1.8rem;
            }

            .contact-card h3 {
                font-size: 1.1rem;
            }

            .contact-card p {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <?php include_once 'includes/header.php'; ?>

    <main>
        <section class="banner-section">
            <div class="container">
                <h1>Contact Us</h1>
            </div>
        </section>

        <div class="container">
            <section class="page-content" aria-labelledby="contact-heading">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div class="form-container">
                    <form method="POST" id="contactForm" class="contact-form">
                        <div class="form-group">
                            <label for="name">Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required 
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                   aria-label="Name">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                   aria-label="Email">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject <span class="required">*</span></label>
                            <input type="text" id="subject" name="subject" class="form-control" required 
                                   value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" 
                                   aria-label="Subject">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message <span class="required">*</span></label>
                            <textarea id="message" name="message" class="form-control" rows="5" required 
                                      aria-label="Message"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
                
                <div class="contact-info">
                    <h2 id="contact-heading">Other Ways to Reach Us</h2>
                    <div class="contact-grid">
                        <div class="contact-card">
                            <i class="fas fa-envelope"></i>
                            <h3>Email</h3>
                            <p><a href="mailto:editor@newshub.com" aria-label="Email editor">editor@newshub.com</a></p>
                        </div>
                        <div class="contact-card">
                            <i class="fas fa-phone"></i>
                            <h3>Phone</h3>
                            <p>+1 (555) 123-4567</p>
                        </div>
                        <div class="contact-card">
                            <i class="fas fa-map-marker-alt"></i>
                            <h3>Address</h3>
                            <p>123 News Street<br>Media City, MC 12345</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>