# Modern Novels WordPress Theme

Modern Novels is a clean, elegant, bold and responsive WordPress magazine theme for news, newspapers, magazines, publishing, blogs, reviews and novels websites.

Repository: https://github.com/Leresco/Modern-Novels

## Starter features
- Responsive magazine layout and mobile navigation
- Custom logo, primary/footer menus and featured images
- Main sidebar and three footer widget areas
- Search form and archive pagination
- WooCommerce and bbPress theme support declarations
- RTL-aware layout foundations and translation-ready setup
- Lightweight CSS and vanilla JavaScript

## Installation
1. Download this repository as a ZIP and extract it.
2. Upload the modern-novels folder to wp-content/themes, or zip that folder and upload it in WordPress under Appearance, Themes, Add New, Upload Theme.
3. Activate Modern Novels.
4. Assign a menu and add widgets.

## Roadmap
The starter foundation is in place. Next phases add the configurable homepage/banner slider, Customizer settings, post layouts, social links, color and typography controls, single-page layout options, WooCommerce styling, and further accessibility/performance refinements.

## License
GPL-2.0-or-later.


## Phase 15: Paystack membership payments

The theme includes Paystack checkout initialization, server-side transaction verification, signed webhook handling, private payment records, and automatic membership expiry updates.

### Configure Paystack securely

Add the following constants to `wp-config.php` above the stop-editing line:

```php
define( 'MN_PAYSTACK_SECRET_KEY', 'sk_test_REPLACE_WITH_YOUR_TEST_SECRET' );
define( 'MN_PAYSTACK_WEBHOOK_SECRET', 'whsec_REPLACE_WITH_YOUR_WEBHOOK_SIGNING_SECRET' );
define( 'MN_PAYSTACK_PRICE_30', 150000 );   // ₦1,500 in kobo
define( 'MN_PAYSTACK_PRICE_90', 400000 );   // ₦4,000 in kobo
define( 'MN_PAYSTACK_PRICE_180', 750000 );  // ₦7,500 in kobo
define( 'MN_PAYSTACK_PRICE_365', 1400000 ); // ₦14,000 in kobo
```

These are sample prices. Change them to your actual prices. Use a Paystack test secret while testing. Never commit a secret key to GitHub or put it in public theme settings.

### WordPress pages

- Membership page: `[mn_membership_status]`
- Standalone plan cards: `[mn_membership_plans]`
- Admin manual membership grants: `[mn_membership_admin]`

The callback returns to `/membership/`. If your Membership page uses another slug, update the destination in `modern_novels_paystack_callback_action()`.

### Paystack webhook

Set the webhook URL in your Paystack dashboard to:

`https://YOUR-DOMAIN.example/wp-admin/admin-post.php?action=mn_paystack_webhook`

Replace the example domain with your actual HTTPS website domain. Generate the webhook signing secret in Paystack Dashboard under Developers > API configuration > Webhook signing secret, then set it as `MN_PAYSTACK_WEBHOOK_SECRET`. The integration validates the timestamped `Paystack-Signature` header and retains the legacy `X-Paystack-Signature` check while that header is still provided.

Before accepting real payments, test successful and failed payments, duplicate webhook delivery, membership expiry, and HTTPS.
