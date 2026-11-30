# The ONIO Kart

Responsive WordPress theme for the ONIO marketing website.

## Install

1. Copy this repository into `wp-content/themes/theoniokart`.
2. Activate **The ONIO Kart** from **Appearance → Themes**.
3. Use the `home`, `services`, `packages`, `about`, `how-it-works`, `resources`, `faqs`, `book`, and `contact` pages.

The theme uses standard WordPress page permalinks. If an existing Local site has stale rewrite rules, open **Settings → Permalinks** and click **Save Changes**.

## Local development

Keep the Local site domain and WordPress `home` / `siteurl` values identical. Configure the domain through the Local app rather than editing its generated router files.

## Integrations

Configure these in **Appearance → Customize → Booking & Payments**:

- Calendly event URL (defaults to `https://calendly.com/softvarse/30min`). Consultation buttons open its scheduling popup; the `/book` page also keeps an inline scheduler.
- PayPal hosted checkout URL

The Calendly event must be active and have availability configured. If no Calendly URL is available, consultation buttons continue to the `/book` page.

Until PayPal is configured, checkout shows setup guidance and links to Contact instead of opening a placeholder URL.
