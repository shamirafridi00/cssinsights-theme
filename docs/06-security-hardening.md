# Security Hardening & Best Practices

This document outlines the security measures implemented in the CSS Insights WordPress theme to ensure a safe learning environment.

## 1. Automated Security Headers
The following HTTP security headers are automatically injected into every request (non-admin) to protect against common web attacks:

| Header | Purpose |
|--------|---------|
| `X-Content-Type-Options: nosniff` | Prevents the browser from interpreting files as a different MIME type. |
| `X-Frame-Options: SAMEORIGIN` | Protects against Clickjacking by ensuring the site can only be embedded in frames on the same domain. |
| `X-XSS-Protection: 1; mode=block` | Enables the browser's XSS filtering and forces a block if an attack is detected. |
| `Referrer-Policy: strict-origin-when-cross-origin` | Controls how much referrer information is sent with requests. |

## 2. WordPress Core Hardening
We have implemented several theme-level hooks to reduce the attack surface:

- **Login Obfuscation**: Generic error messages are displayed on the login screen to prevent username enumeration ("Something is wrong!").
- **Version Masking**: The WordPress version number is removed from the site header, scripts, and stylesheets to prevent targeted exploits based on version history.
- **XML-RPC Restricted**: Disabled to prevent brute-force attacks and DDoS vulnerability.
- **Header Cleanup**: Removed unnecessary legacy links like RSD, WLWManifest, and Shortlinks.

## 3. Recommended Server-Side Hardening
For maximum security, ensure your `.htaccess` (LiteSpeed/Apache) or Nginx config includes:

### Block Access to Sensitive Files
```apache
<Files wp-config.php>
order allow,deny
deny from all
</Files>

<Files .htaccess>
order allow,deny
deny from all
</Files>
```

### Disable Directory Browsing
```apache
Options -Indexes
```

## 4. Installed Security Plugins
- **Loginizer**: Configured to limit login attempts (5 attempts → 1 hour lock).
- **SpeedyCache**: Used for secure asset delivery.

## 5. Comment Spam Protection
- **Website Field Removed**: Prevents automated bots from using the comment section for SEO link building.
- **Manual Moderation**: First-time commenters are automatically held for manual review.
