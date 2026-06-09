# Bluehost deployment guide — Souq Aarsal

## 1. Initial WordPress setup (Bluehost)

1. Log in to Bluehost → **My Sites** → create or open your WordPress site.
2. Complete WordPress install with domain **souqaarsal.com**.
3. Install plugins from **Plugins → Add New**:
   - **WooCommerce**
   - **Polylang** (recommended) or WPML
4. Run WooCommerce setup wizard (currency **LBP** or **USD** as you prefer, country **Lebanon**).

## 2. Deploy custom code

### Option A — Git (recommended)

If SSH/Git is enabled on your Bluehost Pro plan:

```bash
ssh user@your-server
cd ~/public_html   # or your WordPress root

# Clone only wp-content custom paths, or full repo
git clone https://github.com/YOUR_USER/souq-aarsal.git temp-repo
cp -r temp-repo/wp-content/themes/souq-aarsal wp-content/themes/
cp -r temp-repo/wp-content/plugins/souq-aarsal-core wp-content/plugins/
```

For updates:

```bash
git pull origin main
```

### Option B — File Manager / FTP

Upload these folders from this repo:

- `wp-content/themes/souq-aarsal/`
- `wp-content/plugins/souq-aarsal-core/`

## 3. Activate

1. **Appearance → Themes** → activate **Souq Aarsal**
2. **Plugins** → activate **Souq Aarsal Core**
3. **Settings → General** → Site Language: **العربية**
4. **Settings → Reading** → Homepage: default (theme uses `front-page.php` automatically)
5. **WooCommerce → Settings**:
   - Store address: Aarsal, Beqaa, Lebanon
   - Enable **Cash on delivery** (auto-enabled by plugin on first load)
   - Emails: from `info@souqaarsal.com`

## 4. WooCommerce pages

WooCommerce creates Shop, Cart, Checkout, My Account. No Elementor pages needed.

## 5. Polylang (optional)

1. Add languages: Arabic (default), English, French
2. Translate products and categories in Polylang
3. RTL applies automatically for Arabic via theme `souq_aarsal_is_rtl()`

## 6. Testing checklist

- [ ] Homepage loads with hero, categories, product sections
- [ ] Shop archive: search, filter, sort
- [ ] AJAX add to cart from product card
- [ ] Cart drawer opens; quantity +/- updates totals
- [ ] Quick view modal works
- [ ] Checkout with COD completes
- [ ] Thank-you page shows WhatsApp button with order details
- [ ] Order confirmation email sends from info@souqaarsal.com

## 7. What stays in WooCommerce admin

- Products, categories (beyond defaults), stock, prices, sales
- Orders and order status
- Coupons

Everything else is in Git: theme + plugin.
