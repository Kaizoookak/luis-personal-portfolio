
<?php
/**
 * Luis Personal Portfolio Theme Functions
 *
 * @package LuisPortfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

// Load theme setup
require_once get_theme_file_path('/includes/theme-setup.php');

// Load CSS and JavaScript
require_once get_theme_file_path('/includes/enqueue.php');

// =========================================
// CONTACT FORM - SECURE EMAIL HANDLER
// =========================================

add_action('wp_ajax_luis_contact_submit', 'luis_handle_contact_submit');
add_action('wp_ajax_nopriv_luis_contact_submit', 'luis_handle_contact_submit');

function luis_handle_contact_submit() {

    if (
        !isset($_POST['nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'luis_contact_form')
    ) {
        wp_send_json_error(array(
            'message' => 'Security verification failed. Please refresh the page and try again.'
        ), 403);
    }

    // Honeypot anti-spam field
    if (!empty($_POST['website'])) {
        wp_send_json_error(array(
            'message' => 'Your message could not be submitted.'
        ), 400);
    }

    $name = isset($_POST['name'])
        ? sanitize_text_field(wp_unslash($_POST['name']))
        : '';

    $email = isset($_POST['email'])
        ? sanitize_email(wp_unslash($_POST['email']))
        : '';

    $subject = isset($_POST['subject'])
        ? sanitize_text_field(wp_unslash($_POST['subject']))
        : '';

    $message = isset($_POST['message'])
        ? sanitize_textarea_field(wp_unslash($_POST['message']))
        : '';

    if (
        empty($name) ||
        empty($email) ||
        empty($subject) ||
        empty($message) ||
        !is_email($email)
    ) {
        wp_send_json_error(array(
            'message' => 'Please complete all fields and enter a valid email address.'
        ), 400);
    }

    if (
        strlen($name) > 100 ||
        strlen($subject) > 150 ||
        strlen($message) > 5000
    ) {
        wp_send_json_error(array(
            'message' => 'Some fields exceed the allowed length. Please shorten your message.'
        ), 400);
    }

    $recipient = 'occ.consolacion.luiskarl@gmail.com';

    $email_subject = '[Portfolio Contact] ' . $subject;

    $email_body = "You received a new message through your portfolio website.\n\n";
    $email_body .= "Name: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n";
    $email_body .= "Subject: " . $subject . "\n\n";
    $email_body .= "Message:\n" . $message . "\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );

    $sent = wp_mail($recipient, $email_subject, $email_body, $headers);

    if (!$sent) {
        wp_send_json_error(array(
            'message' => 'Sorry, your message could not be sent right now. Please try again later.'
        ), 500);
    }

    wp_send_json_success(array(
        'message' => 'Your message has been sent successfully! Thank you for reaching out.'
    ));
}
