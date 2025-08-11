<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Mail;

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Mail::raw('This is a test email from your Moonchild Laravel application!', function($message) {
        $message->to('ouano.rjay419@gmail.com')
                ->subject('Test Email - Moonchild Laravel');
    });
    
    echo "✅ Email sent successfully!\n";
    echo "Check your inbox: ouano.rjay419@gmail.com\n";
    
} catch (Exception $e) {
    echo "❌ Email failed to send:\n";
    echo "Error: " . $e->getMessage() . "\n";
}

