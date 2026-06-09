# Souq Aarsal — WordPress + WooCommerce

Custom supermarket e-commerce site for [SouqAarsal.com](https://souqaarsal.com) — Aarsal, Beqaa, Lebanon.

## Repository structure

```
wp-content/
  themes/souq-aarsal/       ← Custom theme (layout, styling, templates)
  plugins/souq-aarsal-core/ ← Custom plugin (WooCommerce logic, AJAX, WhatsApp)
```

WordPress core and `wp-config.php` live on the server and are **not** tracked in Git.

## Bluehost deployment

1. Install WordPress via Bluehost (one-click or existing install).
2. Install and activate **WooCommerce**.
3. Optional: **Polylang** or **WPML** for English/French.
4. Clone this repo into your site root, or copy only `wp-content/themes/souq-aarsal` and `wp-content/plugins/souq-aarsal-core`.
5. Activate theme **Souq Aarsal** and plugin **Souq Aarsal Core**.
6. WooCommerce → Settings → General: set store address (Aarsal, Beqaa, Lebanon).
7. WooCommerce → Settings → Emails: sender `info@souqaarsal.com`.
8. Settings → Reading: set homepage to a static page or use default `front-page.php`.
9. Permalinks: Post name (`/%postname%/`).

### Git on Bluehost

If SSH/Git is available on your plan:

```bash
cd ~/public_html
git clone <your-repo-url> .
# Or add remote to existing install and pull only wp-content paths
```

Recommended: track only `wp-content/themes/souq-aarsal` and `wp-content/plugins/souq-aarsal-core` in this repo.

## Store settings

| Setting | Value |
|---------|-------|
| Email | info@souqaarsal.com |
| WhatsApp | +961 71 641 635 |
| Main language | Arabic (RTL) |
| Payment | Cash on delivery (COD) |

## Development in Cursor

All layout, styling, and shop behavior is in the theme and plugin. Manage products and orders in WooCommerce admin only.

## Categories (created on plugin activation)

1. المياه والمشروبات
2. المعلبات والمواد التموينية
3. السكاكر
4. مواد التنظيف
5. العناية الشخصية
6. قسم العروضات والخصومات
