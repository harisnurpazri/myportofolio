<?php
/**
 * Contact Page
 * Contact form with PHP mailer
 */

$messageSent = false;
$errorMessage = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $errorMessage = 'Invalid security token. Please try again.';
    } else {
        // Sanitize input
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        
        // Validation
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $errorMessage = 'All fields are required.';
        } elseif (!validateEmail($email)) {
            $errorMessage = 'Please enter a valid email address.';
        } else {
            // Prepare email
            $to = CONTACT_EMAIL;
            $emailSubject = 'Portfolio Contact: ' . $subject;
            $emailMessage = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #6366f1; color: white; padding: 20px; }
                        .content { padding: 20px; background: #f9fafb; }
                        .field { margin-bottom: 15px; }
                        .label { font-weight: bold; color: #374151; }
                        .value { color: #6b7280; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>New Contact Form Submission</h2>
                        </div>
                        <div class='content'>
                            <div class='field'>
                                <div class='label'>Name:</div>
                                <div class='value'>{$name}</div>
                            </div>
                            <div class='field'>
                                <div class='label'>Email:</div>
                                <div class='value'>{$email}</div>
                            </div>
                            <div class='field'>
                                <div class='label'>Subject:</div>
                                <div class='value'>{$subject}</div>
                            </div>
                            <div class='field'>
                                <div class='label'>Message:</div>
                                <div class='value'>" . nl2br($message) . "</div>
                            </div>
                        </div>
                    </div>
                </body>
                </html>
            ";
            
            // Send email
            if (sendEmail($to, $emailSubject, $emailMessage, $email, $name)) {
                $messageSent = true;
            } else {
                $errorMessage = 'Failed to send message. Please try again later.';
            }
        }
    }
}

$csrfToken = generateCsrfToken();
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title glitch" data-text="Contact">Contact</h1>
        <p class="page-subtitle">Get In Touch for Security Consulting</p>
    </div>
</section>

<!-- Contact Section -->
<section class="section contact-section">
    <div class="container">
        <div class="contact-layout">
            <!-- Contact Info -->
            <div class="contact-info">
                <div class="section-header">
                    <span class="section-tag">Get In Touch</span>
                    <h2 class="section-title">Let's Work Together</h2>
                    <p class="section-description">
                        Have a security project in mind? Need a penetration test? 
                        Let's discuss how I can help secure your digital assets.
                    </p>
                </div>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Phone</h4>
                            <a href="tel:+1234567890">+1 (234) 567-890</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Location</h4>
                            <p>Jakarta, Indonesia</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Response Time</h4>
                            <p>Usually within 24 hours</p>
                        </div>
                    </div>
                </div>
                
                <div class="social-links">
                    <h4>Connect on Social Media</h4>
                    <div class="social-icons">
                        <a href="#" class="social-icon" aria-label="LinkedIn" target="_blank" rel="noopener">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="GitHub" target="_blank" rel="noopener">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Twitter" target="_blank" rel="noopener">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <?php if ($messageSent): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <h3>Message Sent Successfully!</h3>
                    <p>Thank you for your message. I'll get back to you as soon as possible.</p>
                </div>
                <?php elseif ($errorMessage): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <h3>Error</h3>
                    <p><?php echo htmlspecialchars($errorMessage); ?></p>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="contact-form" id="contactForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i>
                            Full Name
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               class="form-input" 
                               required 
                               placeholder="Enter your name"
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email Address
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-input" 
                               required 
                               placeholder="your.email@example.com"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">
                            <i class="fas fa-tag"></i>
                            Subject
                        </label>
                        <input type="text" 
                               id="subject" 
                               name="subject" 
                               class="form-input" 
                               required 
                               placeholder="What is this regarding?"
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">
                            <i class="fas fa-comment"></i>
                            Message
                        </label>
                        <textarea id="message" 
                                  name="message" 
                                  class="form-textarea" 
                                  rows="6" 
                                  required 
                                  placeholder="Tell me about your project or inquiry..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="cyber-btn cyber-btn-primary cyber-btn-large">
                        <span>Send Message</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
