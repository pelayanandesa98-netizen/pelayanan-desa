<?php
// PHPMailer main class
// Source: https://github.com/PHPMailer/PHPMailer
// This is a stub for PHPMailer class
// For full functionality, download PHPMailer from GitHub
class PHPMailer {
    public $isSMTP = false;
    public $Host;
    public $SMTPAuth;
    public $Username;
    public $Password;
    public $SMTPSecure;
    public $Port;
    public $From;
    public $FromName;
    public $addAddress = [];
    public $Subject;
    public $Body;
    public $isHTML = false;
    public $AltBody;
    public $ErrorInfo = '';
    public function isSMTP() { $this->isSMTP = true; }
    public function addAddress($email, $name = '') { $this->addAddress[] = [$email, $name]; }
    public function send() { return false; } // Stub: always fail
}
?>