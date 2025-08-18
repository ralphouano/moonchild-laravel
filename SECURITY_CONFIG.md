# Security Configuration Guide

## Environment Variables for Production

Copy these settings to your `.env` file for production deployment:

```bash
# Security Settings
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Session Security
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict

# Password Security
PASSWORD_MIN_LENGTH=8
PASSWORD_REQUIRE_UPPERCASE=true
PASSWORD_REQUIRE_LOWERCASE=true
PASSWORD_REQUIRE_NUMBERS=true
PASSWORD_REQUIRE_SYMBOLS=true
PASSWORD_MAX_AGE_DAYS=90

# Rate Limiting
RATE_LIMIT_AUTH_ATTEMPTS=5
RATE_LIMIT_AUTH_DECAY=15
RATE_LIMIT_API_REQUESTS=60
RATE_LIMIT_ADMIN_REQUESTS=120

# File Upload Security
FILE_UPLOAD_MAX_SIZE=5120
FILE_UPLOAD_SECURE_STORAGE=true

# Security Headers
XSS_PROTECTION_ENABLED=true
CSP_ENABLED=true
X_FRAME_OPTIONS=DENY
X_CONTENT_TYPE_OPTIONS=nosniff
REFERRER_POLICY=strict-origin-when-cross-origin

# Monitoring
LOG_SECURITY_EVENTS=true
LOG_FAILED_LOGINS=true
FAILED_LOGIN_THRESHOLD=5
LOCKOUT_DURATION=15
```

## Security Checklist

### Before Production Deployment:
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate new `APP_KEY`
- [ ] Use HTTPS (`APP_URL=https://...`)
- [ ] Enable session encryption
- [ ] Set secure cookie options
- [ ] Configure rate limiting
- [ ] Enable security headers
- [ ] Remove test routes
- [ ] Add database indexes

### Ongoing Security:
- [ ] Regular dependency updates
- [ ] Security monitoring
- [ ] Log analysis
- [ ] Penetration testing
- [ ] Security audits
