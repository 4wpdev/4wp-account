<p align="center">
  <a href="https://4wp.dev/plugin/4wp-account/"><img src="assets/images/banner-1544x500.gif" alt="4WP Account — user account page with social login for WordPress" width="100%"></a>
</p>

# 4WP Account

[![WordPress.org](https://img.shields.io/wordpress/plugin/v/4wp-account?style=flat-square&label=WordPress.org)](https://wordpress.org/plugins/4wp-account/)
[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg?style=flat-square)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress 6.4+](https://img.shields.io/badge/WordPress-6.4%2B-blue.svg?style=flat-square)](https://wordpress.org/)
[![PHP 8.0+](https://img.shields.io/badge/PHP-8.0%2B-777bb4.svg?style=flat-square)](https://www.php.net/)

**Free user account page with social login for WordPress.** One front-end page: guests sign in or register, members get their profile cabinet. Email/password plus **Google, GitHub, Facebook and TikTok** — OAuth goes straight from your server to the provider, no third-party service. Native **Gutenberg** blocks, each with a matching **shortcode**. WooCommerce optional.

**Google** · **GitHub** · **Facebook** · **TikTok** · **Email** · **X soon**

[Plugin page](https://4wp.dev/plugin/4wp-account/) · [WordPress.org](https://wordpress.org/plugins/4wp-account/) · [Video overview](https://www.youtube.com/watch?v=Y1h967cCzww) · [Shorts](https://www.youtube.com/shorts/l1eoW3NmEfg) · [`readme.txt`](readme.txt)

Requires WordPress 6.4+ · Tested up to **7.1** · PHP 8.0+ · **Stable: 1.2.0**

## See it in action

<table>
  <tr>
    <td align="center" width="68%">
      <a href="https://www.youtube.com/watch?v=Y1h967cCzww"><img src="assets/images/video-overview.jpg" alt="4WP Account — 60-second overview on YouTube" width="100%"></a><br>
      <sub><b>Overview, 60 s</b> — watch on YouTube</sub>
    </td>
    <td align="center" width="32%">
      <a href="https://www.youtube.com/shorts/l1eoW3NmEfg"><img src="assets/images/video-shorts.jpg" alt="4WP Account — Shorts on YouTube" width="100%"></a><br>
      <sub><b>Shorts, 30 s</b> — watch on YouTube</sub>
    </td>
  </tr>
</table>

## Features

- **User account page** — one page for guests (sign-in) and members (cabinet)
- **User registration** — follows **Settings → General → Anyone can register**
- **User profile** — configurable account menu (dashboard, WooCommerce, extras)
- **Social login** — Google, GitHub, TikTok, Facebook (live); X (coming soon)
- **Email/password** — first-class provider, no WooCommerce required
- **Gutenberg blocks + shortcodes** — every block has a shortcode equivalent
- **Appearance** — guest card background, border, radius; native / solid / icon social buttons
- **wp-login.php** — optional replace, only if the account page already hosts a login form
- **Private by design** — tokens are exchanged server-side; no data is sent to 4wp.dev
- REST API: `forwp-account/v1`
- Optional WooCommerce social buttons on My Account forms

## Screenshots

| | |
|---|---|
| ![Auth / Register methods](.wordpress-org/assets/screenshot-1.png)<br><sub>**1.** Admin — Auth / Register methods (email and social networks)</sub> | ![Account page sign-in](.wordpress-org/assets/screenshot-2.png)<br><sub>**2.** Front-end — account page sign-in (email/password and social login)</sub> |
| ![Account menu dropdown](.wordpress-org/assets/screenshot-3.png)<br><sub>**3.** Header — account menu block dropdown</sub> | ![Appearance](.wordpress-org/assets/screenshot-4.png)<br><sub>**4.** Admin — Appearance of the guest sign-in card</sub> |
| ![Settings → Pages](.wordpress-org/assets/screenshot-5.png)<br><sub>**5.** Admin — Settings → Pages (account page and wp-login replacement)</sub> | |

## How it works

```mermaid
flowchart LR
  A[Visitor] --> B[Provider button<br>on account page]
  B --> C["/wp-json/forwp-account/v1/auth/{provider}"]
  C --> D[Provider OAuth<br>with state]
  D --> E["callback/{provider}"]
  E --> F[Server-side<br>token exchange]
  F --> G[WP user:<br>match by email or<br>new subscriber]
  G --> H[Account page<br>as a member]
```

Optional: `wp-login.php` is replaced by the account page, but only when that page really contains the Account block or a login shortcode.

## Installation

1. Install **4WP Account** from [WordPress.org](https://wordpress.org/plugins/4wp-account/) or upload it to `wp-content/plugins/4wp-account/`, then activate.
2. Open **4WP Account → Auth / Register**. Enable email/password and any social networks; paste OAuth credentials.
3. Copy each **Redirect URI** into the Google, GitHub, Facebook or TikTok app.
4. Create a page, add the **Account** block (`forwp/account`) or `[forwp_account]`.
5. Select that page under **Settings → Pages**. Optionally replace `wp-login.php` once the form is on the page.
6. Add **Account Menu** to the header. Style the guest card under **Appearance**.

## Gutenberg blocks and shortcodes

| Use case | Block | Shortcode |
|----------|--------|-----------|
| Account page (sign-in or cabinet) | `forwp/account` | `[forwp_account]` |
| Header icon + account dropdown | `forwp/account-menu` | `[forwp_account_menu]` |
| Header/menu account link | `forwp/account-link` | `[forwp_account_link]` |
| Social sign-in buttons | `forwp/auth-buttons` | `[forwp_account_signin_buttons providers="gmail,github"]` |
| Single social button | — | `[forwp_account_login provider="gmail"]` |

## REST API

Base URL: `/wp-json/forwp-account/v1/`

| Route | Description |
|-------|-------------|
| `GET /auth/{provider}` | Get OAuth authorization URL |
| `GET /callback/{provider}` | OAuth callback handler |

## OAuth redirect URIs

Register these in your provider console (copy the exact value from **Auth / Register**):

- Google: `{site}/wp-json/forwp-account/v1/callback/gmail`
- GitHub: `{site}/wp-json/forwp-account/v1/callback/github`
- TikTok: `{site}/wp-json/forwp-account/v1/callback/tiktok`
- Facebook: `{site}/wp-json/forwp-account/v1/callback/facebook`

## Progress

- **1.0.1** — Google (Gmail) OAuth, shortcodes, WooCommerce integration
- **1.0.3** — GitHub provider, account blocks, required OAuth `state`
- **1.0.7** — Appearance tab, brand buttons, email/password as a provider, TikTok
- **1.1.0** — Stable account release: account page, registration, profile cabinet, wp-login replacement
- **1.2.0** — Facebook sign-in (Meta), Facebook Login for Business

**Next:** X sign-in.

## FAQ

### Is this a membership plugin for a user account?

Yes. It is a **membership** layer: one front-end **user account** for sign-in, **user registration**, and a logged-in **user profile** cabinet. It does not sell plans or paywalls.

### Does it support user registration?

**User registration** follows WordPress **Settings → General → Anyone can register**. Social networks can also create a subscriber on first login.

### Where is the user profile?

The **user profile** cabinet is the account page after login. Set the page in **Settings → Pages**; menu sections in **Settings → Account Menu**.

### Can members sign in with social networks?

Yes. Google, GitHub, TikTok, and Facebook are live when enabled. X is coming soon. Buttons can use native brand colors and icons.

### Are there Gutenberg blocks and shortcodes?

Yes. Every block listed above has a shortcode. See **Settings → Blocks / Shortcodes**.

### Can I hide wp-login.php?

Only when a published account page already contains `forwp/account`, `forwp/auth-buttons`, `[forwp_account]`, `[forwp_account_signin_buttons]`, or `[woocommerce_my_account]`. Logout and password-reset URLs on `wp-login.php` stay intact.

### Do I need WooCommerce?

No. Membership, user account, registration, social login, and blocks work without it.

### Is any data sent to 4wp.dev?

No. OAuth tokens are exchanged server-side. Profile email and name from the provider are stored in WordPress user records only.

## Changelog

### 1.2.0

- Facebook sign-in (Meta): Facebook Login or Facebook Login for Business (optional Configuration ID)
- Facebook: Graph API v23.0; sign-in without email
- TikTok: `user.info.basic` only; username field removed

### 1.1.0

- Stable membership release: user account, user registration, user profile cabinet
- Settings → Pages: replace `wp-login.php` only when the page already has a login block or shortcode
- Behavior (toolbar, subscriber redirect) moved next to the account page
- Gutenberg blocks and shortcodes documented under Settings → Blocks / Shortcodes
- Tested up to WordPress 7.1

### 1.0.7

- Appearance tab: guest card tokens, live preview, two-field layout
- Social buttons: native / solid / icons
- Auth / Register method cards; email/password as a first-class provider
- TikTok live; Facebook and X coming soon
- Forms tab removed

Full history: [`readme.txt`](readme.txt).

## Credits

A plugin by **[4WP](https://4wp.dev/)** · Contributors: **4wpdev**, **anatolikkk** · More plugins: [4wp.dev/plugins](https://4wp.dev/plugins/)

## License

GPL-2.0-or-later
