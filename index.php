<?php
/**
 * Engineering Solution - Main Page
 * Simple PHP website without Vite/Build tools
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineering Solution - Automation & SPM Specialists</title>
    <meta name="description" content="Special Purpose Machines, Automation Solutions, Machine Vision Systems, and Testing Equipment for industries worldwide.">
    <meta name="keywords" content="SPM, Automation, Machine Vision, Testing Solutions, Mechanical Engineering">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    
    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="highlight">CUTTING EDGE</span><br>
                    AUTOMATION SOLUTIONS
                </h1>
                <p class="hero-subtitle">Your Satisfaction is Mandatory for Us</p>
                <p class="hero-description">
                    We design and manufacture Special Purpose Machines (SPMs) and automation solutions 
                    tailored to your specific requirements. From concept to prototype testing, we provide 
                    complete end-to-end solutions including hardware, software, and commissioning.
                </p>
                <div class="hero-actions">
                    <a href="#solutions" class="btn btn-primary">Explore Solutions</a>
                    <a href="#contact" class="btn btn-secondary">Contact Us</a>
                </div>
            </div>
            <div class="hero-visual">
                <svg viewBox="0 0 400 300" class="hero-svg">
                    <circle cx="200" cy="150" r="80" stroke="var(--cyan-accent)" stroke-width="3" fill="none" stroke-dasharray="8 4"/>
                    <circle cx="200" cy="150" r="50" stroke="var(--orange-accent)" stroke-width="3" fill="none" stroke-dasharray="6 3"/>
                    <circle cx="200" cy="150" r="20" fill="var(--cyan-accent)" opacity="0.6"/>
                    <line x1="120" y1="150" x2="280" y2="150" stroke="var(--orange-accent)" stroke-width="2" stroke-dasharray="4 2"/>
                    <line x1="200" y1="70" x2="200" y2="230" stroke="var(--orange-accent)" stroke-width="2" stroke-dasharray="4 2"/>
                    <rect x="150" y="100" width="100" height="100" stroke="var(--slate-300)" stroke-width="2" fill="none" opacity="0.5"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Mission</h2>
                <p>Empowering businesses with cutting-edge automation solutions</p>
            </div>
            <div class="about-grid">
                <div class="about-content">
                    <p>
                        Our mission is to empower businesses and industries with cutting-edge automation 
                        solutions, seamlessly integrating advanced technologies to optimize processes, 
                        drive efficiency, and unlock unparalleled productivity.
                    </p>
                    <p>
                        We strive to deliver tailored, reliable, and innovative automation solutions that 
                        enhance operational performance, reduce costs, and accelerate growth, enabling our 
                        clients to stay ahead in an ever-evolving digital landscape.
                    </p>
                    <div class="features-grid">
                        <div class="feature-card">
                            <i class="fas fa-globe"></i>
                            <h4>Global Coverage</h4>
                            <p>We provide automation solutions worldwide.</p>
                        </div>
                        <div class="feature-card">
                            <i class="fas fa-shipping-fast"></i>
                            <h4>On-Time Delivery</h4>
                            <p>We deliver within the committed timeline.</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <div class="image-placeholder">
                        <i class="fas fa-cogs"></i>
                        <span>Automation Excellence</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Solutions Section -->
    <section id="solutions" class="solutions-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Solutions</h2>
                <p>Specialized automation and engineering solutions for diverse industries</p>
            </div>
            
            <div class="solutions-intro">
                <p>
                    Special Purpose Machines (SPMs) are customized machines designed to perform specific 
                    tasks or operations, tailored to the unique requirements of a particular manufacturing 
                    process or industry.
                </p>
            </div>

            <div class="solutions-grid">
                <div class="solution-card">
                    <div class="solution-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>Automation Solutions</h3>
                    <p>Custom automation systems designed to streamline your manufacturing processes, reduce manual intervention, and increase productivity.</p>
                    <ul>
                        <li>Robotic Integration</li>
                        <li>Assembly Automation</li>
                        <li>Material Handling</li>
                        <li>Process Automation</li>
                    </ul>
                </div>

                <div class="solution-card">
                    <div class="solution-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Machine Vision Solutions</h3>
                    <p>Advanced vision systems for quality inspection, measurement, guidance, and identification applications.</p>
                    <ul>
                        <li>Quality Inspection</li>
                        <li>Dimensional Measurement</li>
                        <li>Barcode/OCR Reading</li>
                        <li>Defect Detection</li>
                    </ul>
                </div>

                <div class="solution-card">
                    <div class="solution-icon">
                        <i class="fas fa-vial"></i>
                    </div>
                    <h3>Testing Solutions</h3>
                    <p>Automated testing equipment for functional testing, leak testing, and performance validation.</p>
                    <ul>
                        <li>Pneumatic Leak Testing</li>
                        <li>Functional Testing</li>
                        <li>Pressure Testing</li>
                        <li>End-of-Line Testing</li>
                    </ul>
                </div>

                <div class="solution-card">
                    <div class="solution-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3>Mechanical Engineering</h3>
                    <p>Precision engineering services including jigs, fixtures, gauges, and machined components.</p>
                    <ul>
                        <li>Jigs & Fixtures</li>
                        <li>Receiver Gauges</li>
                        <li>CNC/VMC Components</li>
                        <li>Welding Fixtures</li>
                    </ul>
                </div>

                <div class="solution-card">
                    <div class="solution-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Software Solutions</h3>
                    <p>Custom software development for machine control, HMI, SCADA, and data acquisition systems.</p>
                    <ul>
                        <li>PLC Programming</li>
                        <li>HMI Development</li>
                        <li>SCADA Systems</li>
                        <li>Data Analytics</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Services</h2>
                <p>Comprehensive support throughout the project lifecycle</p>
            </div>

            <div class="services-list">
                <div class="service-item">
                    <div class="service-number">01</div>
                    <div class="service-content">
                        <h3>Consultation & Concept Development</h3>
                        <p>We work closely with you to understand your requirements and develop optimal automation concepts.</p>
                    </div>
                </div>

                <div class="service-item">
                    <div class="service-number">02</div>
                    <div class="service-content">
                        <h3>Design & Engineering</h3>
                        <p>Detailed design, 3D modeling, and engineering analysis to ensure robust and efficient solutions.</p>
                    </div>
                </div>

                <div class="service-item">
                    <div class="service-number">03</div>
                    <div class="service-content">
                        <h3>Manufacturing & Assembly</h3>
                        <p>Precision manufacturing and systematic assembly of machines in our facility.</p>
                    </div>
                </div>

                <div class="service-item">
                    <div class="service-number">04</div>
                    <div class="service-content">
                        <h3>Testing & Validation</h3>
                        <p>Rigorous testing and validation at our facility before dispatch.</p>
                    </div>
                </div>

                <div class="service-item">
                    <div class="service-number">05</div>
                    <div class="service-content">
                        <h3>Installation & Commissioning</h3>
                        <p>On-site installation, commissioning, and operator training at your facility.</p>
                    </div>
                </div>

                <div class="service-item">
                    <div class="service-number">06</div>
                    <div class="service-content">
                        <h3>Support & Maintenance</h3>
                        <p>Ongoing technical support, maintenance, and upgrade services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clients Section -->
    <section id="clients" class="clients-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Clients</h2>
                <p>Trusted by leading industries across sectors</p>
            </div>
            
            <div class="clients-grid">
                <div class="client-category">
                    <i class="fas fa-car"></i>
                    <h4>Automotive</h4>
                    <p>OEMs and Tier-1 suppliers</p>
                </div>
                <div class="client-category">
                    <i class="fas fa-plane"></i>
                    <h4>Aerospace</h4>
                    <p>Precision component manufacturers</p>
                </div>
                <div class="client-category">
                    <i class="fas fa-pills"></i>
                    <h4>Pharmaceutical</h4>
                    <p>Drug manufacturing companies</p>
                </div>
                <div class="client-category">
                    <i class="fas fa-box"></i>
                    <h4>Packaging</h4>
                    <p>Packaging solution providers</p>
                </div>
                <div class="client-category">
                    <i class="fas fa-microchip"></i>
                    <h4>Electronics</h4>
                    <p>Electronic component manufacturers</p>
                </div>
                <div class="client-category">
                    <i class="fas fa-industry"></i>
                    <h4>General Manufacturing</h4>
                    <p>Diverse industrial sectors</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header">
                <h2>Get In Touch</h2>
                <p>Let's discuss your automation requirements</p>
            </div>

            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Address:</strong>
                            <p>Pataudi Road, Opp. Animal Hospital, Kadipur Chungi,<br>Near Reliance Fresh, Gurugram, Haryana - 122001</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <strong>Phone:</strong>
                            <p>+91-7056512555</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email:</strong>
                            <p>sachin.saroha@esmechanical.in</p>
                        </div>
                    </div>

                    <div class="contact-registrations">
                        <h4>Registrations</h4>
                        <p><strong>GST No:</strong> 06DIRPK6382P1Z8</p>
                        <p><strong>DUNS No:</strong> 675478409</p>
                        <p><strong>MSME No:</strong> UDYAM-HR-05-0021345</p>
                    </div>
                </div>

                <div class="contact-form-wrapper">
                    <form class="contact-form" action="#" method="POST">
                        <h3>Send us a Message</h3>
                        
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>

                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <input type="text" id="company" name="company">
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>

<!-- JavaScript -->
<script src="assets/js/main.js"></script>

</body>
</html>
