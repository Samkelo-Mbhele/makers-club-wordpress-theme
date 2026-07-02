<?php
/**
 * Makers Club Theme v5 - functions.php
 */

function makers_club_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array(
    'height'      => 80,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
  ));
  register_nav_menus(array('primary' => __('Primary Menu', 'makers-club')));
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption'));
}
add_action('after_setup_theme', 'makers_club_setup');

function makers_club_scripts() {
  wp_enqueue_style('makers-club-fonts',
    'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap',
    array(), null);
  wp_enqueue_style('font-awesome',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
    array(), '6.5.0');
  wp_enqueue_style('makers-club-style', get_stylesheet_uri(),
    array('makers-club-fonts','font-awesome'), '5.0');
  wp_enqueue_script('makers-club-script',
    get_template_directory_uri() . '/script.js',
    array(), '5.0', true);

  wp_localize_script('makers-club-script', 'makersClub', array(
    'themeUrl' => get_template_directory_uri(),
    'ajaxUrl'  => admin_url('admin-ajax.php'),
    'nonce'    => wp_create_nonce('makers_club_nonce'),
  ));
}
add_action('wp_enqueue_scripts', 'makers_club_scripts');


/* =============================================
   WORKSHOP BOOKING EMAIL HANDLER
   ============================================= */
function makers_club_booking_handler() {
  // Security check
  if (!check_ajax_referer('makers_club_nonce', 'nonce', false)) {
    wp_send_json_error('Security check failed. Please refresh the page and try again.');
    return;
  }

  // Get and sanitize form data
  $name      = sanitize_text_field($_POST['name'] ?? '');
  $email     = sanitize_email($_POST['email'] ?? '');
  $phone     = sanitize_text_field($_POST['phone'] ?? 'Not provided');
  $workshops = sanitize_text_field($_POST['workshops'] ?? '');
  $total     = sanitize_text_field($_POST['total'] ?? '');

  // Validate required fields
  if (empty($name)) {
    wp_send_json_error('Please enter your full name.');
    return;
  }
  if (empty($email) || !is_email($email)) {
    wp_send_json_error('Please enter a valid email address.');
    return;
  }
  if (empty($workshops)) {
    wp_send_json_error('No workshops selected.');
    return;
  }

  // --- EMAIL TO THE MAKERS CLUB ADMIN ---
  $admin_email   = 'themakersclubpr@outlook.com';
  $admin_subject = '[New Booking] Workshop Registration — ' . $name;
  $admin_body    = '
  <html><body style="font-family:Arial,sans-serif;background:#021a0e;color:#ffffff;padding:30px;">
  <div style="max-width:600px;margin:0 auto;background:#032b15;border-radius:16px;overflow:hidden;border:1px solid #0d5c2a;">

    <div style="background:#007A4D;padding:30px;text-align:center;">
      <h1 style="color:#ffffff;margin:0;font-size:24px;">New Workshop Booking</h1>
      <p style="color:#c8f0d8;margin:8px 0 0;">The Makers Club — Registration System</p>
    </div>

    <div style="padding:30px;">
      <table style="width:100%;border-collapse:collapse;">
        <tr>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#6aab82;font-size:13px;width:140px;">Full Name</td>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#ffffff;font-weight:bold;">' . esc_html($name) . '</td>
        </tr>
        <tr>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#6aab82;font-size:13px;">Email Address</td>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#ffffff;">' . esc_html($email) . '</td>
        </tr>
        <tr>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#6aab82;font-size:13px;">Phone Number</td>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#ffffff;">' . esc_html($phone) . '</td>
        </tr>
        <tr>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#6aab82;font-size:13px;">Workshops</td>
          <td style="padding:12px 0;border-bottom:1px solid #0d5c2a;color:#ffffff;">' . esc_html($workshops) . '</td>
        </tr>
        <tr>
          <td style="padding:12px 0;color:#6aab82;font-size:13px;">Total Fee</td>
          <td style="padding:12px 0;color:#FFB612;font-weight:bold;font-size:20px;">' . esc_html($total) . '</td>
        </tr>
      </table>

      <div style="background:#043d1e;border-radius:10px;padding:16px;margin-top:24px;border-left:4px solid #DE3831;">
        <p style="color:#c8f0d8;margin:0;font-size:13px;">
          ⚡ Reply to this email to confirm the booking and send payment details to the registrant.
        </p>
      </div>

      <p style="color:#6aab82;font-size:12px;margin-top:24px;">
        Submitted on: ' . date('d F Y \a\t H:i') . '<br/>
        From: The Makers Club Website — makersclub.local
      </p>
    </div>

  </div>
  </body></html>';

  $admin_headers = array(
    'Content-Type: text/html; charset=UTF-8',
    'Reply-To: ' . $name . ' <' . $email . '>',
  );

  // --- CONFIRMATION EMAIL TO THE REGISTRANT ---
  $user_subject = 'Booking Confirmed — The Makers Club';
  $user_body    = '
  <html><body style="font-family:Arial,sans-serif;background:#f5f5f5;padding:30px;">
  <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e0e0e0;">

    <div style="background:#007A4D;padding:30px;text-align:center;">
      <h1 style="color:#ffffff;margin:0;font-size:24px;">Booking Received! 🎉</h1>
      <p style="color:#c8f0d8;margin:8px 0 0;">The Makers Club — KwaZulu-Natal</p>
    </div>

    <div style="padding:30px;">
      <p style="color:#333;font-size:16px;">Hi <strong>' . esc_html($name) . '</strong>,</p>
      <p style="color:#555;line-height:1.7;">Thank you for registering for a workshop at The Makers Club! We have received your booking and will be in touch shortly with payment details and session information.</p>

      <div style="background:#f9f9f9;border-radius:10px;padding:20px;margin:20px 0;border:1px solid #e0e0e0;">
        <h3 style="color:#007A4D;margin:0 0 16px;font-size:16px;">Your Booking Summary</h3>
        <p style="margin:8px 0;color:#333;"><strong>Name:</strong> ' . esc_html($name) . '</p>
        <p style="margin:8px 0;color:#333;"><strong>Email:</strong> ' . esc_html($email) . '</p>
        <p style="margin:8px 0;color:#333;"><strong>Phone:</strong> ' . esc_html($phone) . '</p>
        <p style="margin:8px 0;color:#333;"><strong>Workshops:</strong> ' . esc_html($workshops) . '</p>
        <p style="margin:16px 0 0;font-size:20px;font-weight:bold;color:#DE3831;"><strong>Total: ' . esc_html($total) . '</strong></p>
      </div>

      <div style="background:#fff8e1;border-radius:10px;padding:16px;border-left:4px solid #FFB612;margin-bottom:24px;">
        <p style="color:#555;margin:0;font-size:14px;">
          <strong>Next Steps:</strong><br/>
          Our team will contact you within 24 hours to confirm your spot and share payment details.
        </p>
      </div>

      <p style="color:#555;">If you have any questions, contact us at:</p>
      <p style="color:#007A4D;font-weight:bold;">themakersclubpr@outlook.com</p>
      <p style="color:#555;">+27 68 114 1745</p>

      <hr style="border:none;border-top:1px solid #e0e0e0;margin:24px 0;"/>
      <p style="color:#999;font-size:12px;text-align:center;">
        The Makers Club · KwaZulu-Natal, South Africa<br/>
        Innovate. Create. Impact.
      </p>
    </div>

  </div>
  </body></html>';

  $user_headers = array(
    'Content-Type: text/html; charset=UTF-8',
    'From: The Makers Club <themakersclubpr@outlook.com>',
  );

  // Send both emails
  $admin_sent = wp_mail($admin_email, $admin_subject, $admin_body, $admin_headers);
  $user_sent  = wp_mail($email, $user_subject, $user_body, $user_headers);

  if ($admin_sent) {
    wp_send_json_success(array(
      'message' => 'Booking confirmed! Check your email (' . $email . ') for confirmation details.',
      'admin_sent' => $admin_sent,
      'user_sent'  => $user_sent,
    ));
  } else {
    // Email failed — still save the booking but warn
    wp_send_json_error('Booking received but email failed to send. Please contact us directly at themakersclubpr@outlook.com');
  }
}
add_action('wp_ajax_makers_club_booking', 'makers_club_booking_handler');
add_action('wp_ajax_nopriv_makers_club_booking', 'makers_club_booking_handler');


/* =============================================
   CONTACT FORM EMAIL HANDLER
   ============================================= */
function makers_club_contact_handler() {
  if (!check_ajax_referer('makers_club_nonce', 'nonce', false)) {
    wp_send_json_error('Security check failed.');
    return;
  }

  $name    = sanitize_text_field($_POST['name'] ?? '');
  $email   = sanitize_email($_POST['email'] ?? '');
  $subject = sanitize_text_field($_POST['subject'] ?? 'Website Enquiry');
  $message = sanitize_textarea_field($_POST['message'] ?? '');
  $type    = sanitize_text_field($_POST['enquiry_type'] ?? 'General');

  if (empty($name) || empty($email) || empty($message)) {
    wp_send_json_error('Please fill in all required fields.');
    return;
  }

  $to      = 'themakersclubpr@outlook.com';
  $headers = array(
    'Content-Type: text/html; charset=UTF-8',
    'From: ' . $name . ' <' . $email . '>',
    'Reply-To: ' . $email,
  );
  $body = '<html><body style="font-family:Arial,sans-serif;">
    <h2 style="color:#007A4D;">New ' . esc_html($type) . '</h2>
    <p><strong>Name:</strong> ' . esc_html($name) . '</p>
    <p><strong>Email:</strong> ' . esc_html($email) . '</p>
    <p><strong>Subject:</strong> ' . esc_html($subject) . '</p>
    <p><strong>Message:</strong><br/>' . nl2br(esc_html($message)) . '</p>
  </body></html>';

  wp_mail($to, '[Makers Club] ' . $subject, $body, $headers)
    ? wp_send_json_success('Message sent! We\'ll be in touch soon.')
    : wp_send_json_error('Send failed. Please email us directly at themakersclubpr@outlook.com');
}
add_action('wp_ajax_makers_club_contact', 'makers_club_contact_handler');
add_action('wp_ajax_nopriv_makers_club_contact', 'makers_club_contact_handler');
