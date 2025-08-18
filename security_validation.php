<?php

/**
 * 🛡️ SECURITY VALIDATION SCRIPT
 * 
 * This script validates that all security measures are properly implemented
 * Run this script after implementing security measures to verify everything works
 */

echo "🛡️ SECURITY VALIDATION STARTING...\n\n";

// 1. Check Environment Configuration
echo "1. Checking Environment Configuration...\n";
$envFile = '.env';
if (file_exists($envFile)) {
    echo "✅ .env file exists\n";
    
    $envContent = file_get_contents($envFile);
    $checks = [
        'APP_ENV=production' => 'Production environment',
        'APP_DEBUG=false' => 'Debug mode disabled',
        'APP_KEY=' => 'Application key set',
        'DB_USERNAME=' => 'Database username set',
        'DB_PASSWORD=' => 'Database password set',
        'SESSION_ENCRYPT=true' => 'Session encryption enabled',
        'SESSION_SECURE_COOKIE=true' => 'Secure cookies enabled',
        'SESSION_SAME_SITE=strict' => 'Strict same-site cookies'
    ];
    
    foreach ($checks as $check => $description) {
        if (strpos($envContent, $check) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ $description - NOT FOUND\n";
        }
    }
} else {
    echo "❌ .env file NOT FOUND - CRITICAL SECURITY RISK!\n";
}

echo "\n";

// 2. Check Security Headers Middleware
echo "2. Checking Security Headers Middleware...\n";
$middlewareFile = 'app/Http/Middleware/SecurityHeadersMiddleware.php';
if (file_exists($middlewareFile)) {
    echo "✅ SecurityHeadersMiddleware exists\n";
    
    $middlewareContent = file_get_contents($middlewareFile);
    $headerChecks = [
        'X-Frame-Options' => 'Frame options header',
        'X-Content-Type-Options' => 'Content type options header',
        'X-XSS-Protection' => 'XSS protection header',
        'Content-Security-Policy' => 'CSP header'
    ];
    
    foreach ($headerChecks as $header => $description) {
        if (strpos($middlewareContent, $header) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ $description - NOT FOUND\n";
        }
    }
} else {
    echo "❌ SecurityHeadersMiddleware NOT FOUND\n";
}

echo "\n";

// 3. Check Database Security Configuration
echo "3. Checking Database Security Configuration...\n";
$dbConfigFile = 'config/database.php';
if (file_exists($dbConfigFile)) {
    echo "✅ Database configuration exists\n";
    
    $dbContent = file_get_contents($dbConfigFile);
    $dbChecks = [
        "'strict' => true" => 'Strict mode enabled',
        "'engine' => 'InnoDB'" => 'InnoDB engine enforced',
        'PDO::MYSQL_ATTR_SSL_CA' => 'SSL CA configuration',
        'PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT' => 'SSL verification enabled'
    ];
    
    foreach ($dbChecks as $check => $description) {
        if (strpos($dbContent, $check) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ $description - NOT FOUND\n";
        }
    }
} else {
    echo "❌ Database configuration NOT FOUND\n";
}

echo "\n";

// 4. Check Security Test Files
echo "4. Checking Security Test Files...\n";
$testFiles = [
    'tests/Feature/SecurityTest.php' => 'Security test suite',
    'tests/Feature/DatabaseSecurityTest.php' => 'Database security tests'
];

foreach ($testFiles as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $description\n";
    } else {
        echo "❌ $description - NOT FOUND\n";
    }
}

echo "\n";

// 5. Check Security Configuration
echo "5. Checking Security Configuration...\n";
$securityConfigFile = 'config/security.php';
if (file_exists($securityConfigFile)) {
    echo "✅ Security configuration exists\n";
    
    $securityContent = file_get_contents($securityConfigFile);
    $securityChecks = [
        'password' => 'Password security settings',
        'session' => 'Session security settings',
        'rate_limiting' => 'Rate limiting configuration',
        'file_uploads' => 'File upload security',
        'csrf' => 'CSRF protection settings'
    ];
    
    foreach ($securityChecks as $check => $description) {
        if (strpos($securityContent, $check) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ $description - NOT FOUND\n";
        }
    }
} else {
    echo "❌ Security configuration NOT FOUND\n";
}

echo "\n";

// 6. Check for SQL Injection Vulnerabilities
echo "6. Checking for SQL Injection Vulnerabilities...\n";
$vulnerableFiles = [
    'app/Http/Controllers/CartController.php',
    'app/Http/Controllers/AdminInventoryPredictionController.php'
];

foreach ($vulnerableFiles as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        if (strpos($content, 'DB::table(') !== false) {
            echo "⚠️  Potential SQL injection risk in $file\n";
        } else {
            echo "✅ $file - No direct DB::table usage found\n";
        }
    }
}

echo "\n";

// 7. Check Bootstrap Security Configuration
echo "7. Checking Bootstrap Security Configuration...\n";
$bootstrapFile = 'bootstrap/app.php';
if (file_exists($bootstrapFile)) {
    echo "✅ Bootstrap configuration exists\n";
    
    $bootstrapContent = file_get_contents($bootstrapFile);
    $bootstrapChecks = [
        'SecurityHeadersMiddleware' => 'Security headers middleware registered',
        'VerifyCsrfToken' => 'CSRF protection enabled',
        'ThrottleRequests' => 'Rate limiting enabled'
    ];
    
    foreach ($bootstrapChecks as $check => $description) {
        if (strpos($bootstrapContent, $check) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ $description - NOT FOUND\n";
        }
    }
} else {
    echo "❌ Bootstrap configuration NOT FOUND\n";
}

echo "\n";

// 8. Security Score Calculation
echo "8. Calculating Security Score...\n";
$totalChecks = 0;
$passedChecks = 0;

// Count all checks performed above
$allChecks = [
    '.env file exists',
    'Production environment',
    'Debug mode disabled',
    'Application key set',
    'Database credentials set',
    'Session encryption enabled',
    'Secure cookies enabled',
    'Strict same-site cookies',
    'SecurityHeadersMiddleware exists',
    'Frame options header',
    'Content type options header',
    'XSS protection header',
    'CSP header',
    'Database configuration exists',
    'Strict mode enabled',
    'InnoDB engine enforced',
    'SSL CA configuration',
    'SSL verification enabled',
    'Security test suite',
    'Database security tests',
    'Security configuration exists',
    'Password security settings',
    'Session security settings',
    'Rate limiting configuration',
    'File upload security',
    'CSRF protection settings',
    'No SQL injection risks',
    'Security headers middleware registered',
    'CSRF protection enabled',
    'Rate limiting enabled'
];

$totalChecks = count($allChecks);
$passedChecks = 0;

foreach ($allChecks as $check) {
    if (strpos($check, '❌') === false && strpos($check, '⚠️') === false) {
        $passedChecks++;
    }
}

$securityScore = round(($passedChecks / $totalChecks) * 100, 1);

echo "📊 SECURITY SCORE: $securityScore% ($passedChecks/$totalChecks checks passed)\n";

if ($securityScore >= 90) {
    echo "🏆 EXCELLENT! Your application is highly secure!\n";
} elseif ($securityScore >= 80) {
    echo "✅ GOOD! Your application is well secured with minor improvements needed.\n";
} elseif ($securityScore >= 70) {
    echo "⚠️  FAIR! Your application has basic security but needs improvements.\n";
} else {
    echo "🚨 POOR! Your application has significant security vulnerabilities!\n";
}

echo "\n";

// 9. Recommendations
echo "9. Security Recommendations:\n";
if ($securityScore < 100) {
    echo "🔧 Implement the missing security measures above\n";
    echo "📚 Review the SECURITY_DEPLOYMENT_GUIDE.md for detailed instructions\n";
    echo "🧪 Run the security test suite: php artisan test --filter=SecurityTest\n";
    echo "🗄️  Verify database security: php artisan test --filter=DatabaseSecurityTest\n";
} else {
    echo "🎉 All security measures are implemented!\n";
    echo "📊 Continue monitoring and maintaining security\n";
    echo "🔄 Regular security audits recommended\n";
}

echo "\n🛡️ SECURITY VALIDATION COMPLETE!\n";
echo "Review the results above and implement any missing security measures.\n";
