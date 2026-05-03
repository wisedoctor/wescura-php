<?php
$status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    $status = '<div class="form-message error">Please enter your name, a valid email address, and a short message.</div>';
  } else {
    $to = 'contactus@wescura.com'; // TODO: change to your preferred recipient email
    $subject = 'New Wescura website enquiry from ' . $name;
    $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = "From: no-reply@wescura.com\r\nReply-To: {$email}\r\n";
    $sent = @mail($to, $subject, $body, $headers);
    $status = $sent
      ? '<div class="form-message success">Thank you. Your enquiry has been submitted.</div>'
      : '<div class="form-message error">The form is configured, but the server mail function did not send. Please enable SMTP/mail on the hosting server.</div>';
  }
}
?>
<form class="contact-form" method="post" action="#contact" novalidate>
  <?= $status ?>
  <label for="name">Name</label>
  <input id="name" name="name" type="text" required placeholder="Your name">
  <label for="email">Email</label>
  <input id="email" name="email" type="email" required placeholder="you@example.com" pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$">
  <label for="message">Message</label>
  <textarea id="message" name="message" required rows="5" placeholder="Tell us about your partnership or campaign requirement"></textarea>
  <button class="btn primary" type="submit">Send Enquiry</button>
</form>
