<?php
/**
 * ============================================
 * NovaTech Solutions — Company Profile Website
 * ============================================
 * 
 * Main entry point.
 * Loads configuration and includes all sections.
 * 
 * To run locally:
 *   php -S localhost:8000
 * 
 * Then open http://localhost:8000 in your browser.
 */

// Load company configuration
require_once __DIR__ . '/config.php';

// Handle contact form submission (POST)
$formStatus = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'], $_POST['message'])) {
    $name    = trim(htmlspecialchars($_POST['name']));
    $email   = trim(htmlspecialchars($_POST['email']));
    $subject = isset($_POST['subject']) ? trim(htmlspecialchars($_POST['subject'])) : '';
    $message = trim(htmlspecialchars($_POST['message']));

    if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($message)) {
        // In production, you'd send an email or save to database here.
        // For now, we just set a success status.
        $formStatus = 'success';
    } else {
        $formStatus = 'error';
    }
}

// Render all sections
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/hero.php';
include __DIR__ . '/includes/about.php';
include __DIR__ . '/includes/services.php';
include __DIR__ . '/includes/team.php';
include __DIR__ . '/includes/testimonials.php';
include __DIR__ . '/includes/contact.php';
include __DIR__ . '/includes/footer.php';
