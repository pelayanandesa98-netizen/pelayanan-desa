<?php
// PHPMailer Autoload file
// Source: https://github.com/PHPMailer/PHPMailer
// This is a stub for autoloading PHPMailer classes
spl_autoload_register(function ($class) {
    $prefix = 'PHPMailer\\';
    $base_dir = __DIR__ . '/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});
?>