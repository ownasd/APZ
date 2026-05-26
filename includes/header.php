<?php
/**
 * Header Navigation Component
 * Reusable header for PHP-based website
 */
?>

<header class="main-header" id="main-header">
    <div class="header-container">
        <a href="#home" class="logo" id="header-logo">
            <svg width="40" height="40" viewBox="0 0 100 100" class="logo-icon">
                <circle cx="50" cy="50" r="40" stroke="var(--cyan-accent)" stroke-width="4" fill="none" stroke-dasharray="12 6" />
                <line x1="10" y1="50" x2="90" y2="50" stroke="var(--orange-accent)" stroke-width="4" stroke-dasharray="4 2" />
                <line x1="50" y1="10" x2="50" y2="90" stroke="var(--orange-accent)" stroke-width="4" stroke-dasharray="4 2" />
                <circle cx="50" cy="50" r="10" fill="var(--cyan-accent)" />
                <polygon points="50,35 62,58 38,58" fill="var(--slate-100)" opacity="0.6"/>
            </svg>
            <div class="logo-text">
                <span class="logo-title">ENGINEERING</span>
                <span class="logo-subtitle">SOLUTION</span>
            </div>
        </a>
        <nav class="nav-menu" id="nav-menu">
            <a href="#home" class="nav-link active">Home</a>
            <a href="#about" class="nav-link">About Us</a>
            <a href="#solutions" class="nav-link">Solutions</a>
            <a href="#services" class="nav-link">Services</a>
            <a href="#clients" class="nav-link">Clients</a>
            <a href="#contact" class="nav-link">Contact</a>
        </nav>
        <div class="header-actions">
            <a href="tel:+917056512555" class="btn btn-primary btn-sm contact-btn">
                <i class="fa fa-phone-alt"></i> +91-7056512555
            </a>
            <button class="burger-menu" id="burger-menu" aria-label="Toggle menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </div>
</header>
