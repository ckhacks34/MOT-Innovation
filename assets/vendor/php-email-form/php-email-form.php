<?php
/**
 * Simple PHP Email Form - Replacement for BootstrapMade library
 * Author: Parker (for Chris 🇿🇲)
 */

class PHP_Email_Form {

  public $to;
  public $from_name;
  public $from_email;
  public $subject;
  public $smtp = false;
  public $ajax = false;
  public $honeypot = '';
  private $messages = [];

  // Add message parts
  public function add_message($content, $label = '', $priority = 0) {
    $this->messages[] = [$label, $content];
  }

  // Send the email
  public function send() {
    // Simple honeypot check
    if (!empty($this->honeypot)) {
      return 'Spam detected. Submission blocked.';
    }

    $body = "You have received a new message from your website contact form:\n\n";
    foreach ($this->messages as $msg) {
      $body .= $msg[0] . ": " . $msg[1] . "\n";
    }

    $headers = "From: " . $this->from_name . " <" . $this->from_email . ">\r\n";
    $headers .= "Reply-To: " . $this->from_email . "\r\n";

    // Use SMTP if configured
    if ($this->smtp) {
      return $this->send_smtp($body);
    } else {
      if (mail($this->to, $this->subject, $body, $headers)) {
        return 'Message sent successfully!';
      } else {
        return 'Failed to send message. Please check server mail settings.';
      }
    }
  }

  // Handle SMTP sending manually
  private function send_smtp($body) {
    $host = $this->smtp['host'];
    $port = $this->smtp['port'];
    $username = $this->smtp['username'];
    $password = $this->smtp['password'];

    // Use PHPMailer (if available)
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
      $mail = new PHPMailer\PHPMailer\PHPMailer(true);
      try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = 'tls';
        $mail->Port = $port;

        $mail->setFrom($this->from_email, $this->from_name);
        $mail->addAddress($this->to);
        $mail->Subject = $this->subject;
        $mail->Body = $body;

        $mail->send();
        return 'Message sent successfully via SMTP!';
      } catch (Exception $e) {
        return 'SMTP Error: ' . $mail->ErrorInfo;
      }
    } else {
      return 'PHPMailer not found. Please install it for SMTP support.';
    }
  }
}
?>
