# 🎨 WP Starter Theme

A production-ready WordPress starter theme with **Classic PHP templates** + **Full Site Editing (FSE)** support, full **WooCommerce integration**, custom post types, ACF-ready field groups, Theme Customizer, and clean vanilla CSS.

![WordPress](https://img.shields.io/badge/WordPress-6.4+-21759B?logo=wordpress)
![WooCommerce](https://img.shields.io/badge/WooCommerce-9.0-96588A?logo=woocommerce)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php)
![License](https://img.shields.io/badge/License-GPL_v2-blue)

---

## ✨ Features

- 🎨 **Classic + FSE** — PHP templates (Classic) and `theme.json` (Full Site Editing) both included
- 🛒 **WooCommerce ready** — custom product card, cart fragments, checkout field tweaks, gallery support
- 🧩 **Custom Post Types** — Portfolio, Testimonials, Team Members with custom taxonomies
- 🔧 **ACF field groups** — Hero section, Portfolio, Testimonial, Team fields (registered in PHP)
- 🎛️ **Theme Customizer** — brand colors (with CSS variable output), footer text, social links
- 📐 **CSS Custom Properties** — full design token system, no preprocessor needed
- 🌐 **Navigation** — 4 registered menus, custom Walker class, mobile-responsive
- 🧱 **Widget areas** — Blog sidebar, 3 footer columns, Shop filters
- ⚡ **theme.json** — full color palette, typography scale, spacing system for block editor
- 🔒 **Security** — `ABSPATH` checks everywhere, `esc_*` functions, `wp_kses_post`, nonces
- 🌍 **Translation ready** — text domain throughout, `languages/` folder

---

## 📁 Theme Structure

```
wp-starter-theme/
├── style.css                    # Theme header + full CSS (design tokens, layout, components)
├── functions.php                # Entry point — loads all inc/ files
├── theme.json                   # FSE: color palette, typography, spacing, block styles
│
├── inc/
│   ├── theme-setup.php          # add_theme_support, image sizes, nav menus
│   ├── enqueue.php              # Scripts + styles (theme, Google Fonts, editor)
│   ├── custom-post-types.php    # Portfolio, Testimonial, Team Member CPTs + taxonomies
│   ├── acf-fields.php           # ACF field groups (Hero, Portfolio, Testimonial, Team)
│   ├── woocommerce.php          # WC hooks, wrappers, fragments, loop customization
│   ├── widgets.php              # Register sidebar + footer widget areas
│   ├── menus.php                # Custom Walker_Nav_Menu
│   ├── helpers.php              # starter_get_field(), starter_icon(), starter_star_rating()
│   ├── template-functions.php   # wp_starter_the_logo(), pagination, breadcrumbs, sharing
│   └── customizer.php           # Theme Customizer: colors, footer, social links
│
├── template-parts/
│   └── content/
│       └── content-post.php     # Blog post card (used in index + front-page)
│
├── woocommerce/
│   └── content-product.php      # Overrides WC product loop card
│
├── assets/
│   ├── css/
│   │   ├── editor-style.css     # Styles applied inside Gutenberg editor
│   │   └── woocommerce.css      # WooCommerce-specific styles (enqueued on WC pages only)
│   └── js/
│       └── main.js              # Vanilla JS: menu toggle, scroll, quantity buttons, lazy load
│
├── header.php                   # <head>, sticky header, logo, nav, cart icon
├── footer.php                   # Footer grid, widget areas, social links, copyright
├── index.php                    # Blog loop with sidebar
├── single.php                   # Single post with breadcrumbs, sharing, comments
├── front-page.php               # Homepage: Hero, Featured Products, Testimonials, Blog
├── page.php                     # Default page template
├── sidebar.php                  # Blog sidebar widget area
└── 404.php                      # 404 error page
```

---

## 🚀 Installation

### 1. Add to WordPress

```bash
cd wp-content/themes/
git clone https://github.com/your-username/wp-starter-theme.git
```

Or upload via **Appearance → Themes → Add New → Upload Theme**.

### 2. Activate

Go to **Appearance → Themes** and activate **WP Starter Theme**.

### 3. Install recommended plugins

| Plugin | Purpose |
|---|---|
| **Advanced Custom Fields (ACF)** | Hero section, portfolio, team fields |
| **WooCommerce** | E-commerce functionality |
| **Yoast SEO / RankMath** | SEO meta tags |

### 4. Configure

1. **Appearance → Customize** — set brand colors, social links, footer text
2. **Appearance → Menus** — assign menus to Primary, Footer, Mobile locations
3. **Settings → Reading** — set a static front page → uses `front-page.php`
4. **Appearance → Widgets** — add widgets to Blog Sidebar and Footer columns

---

## 🛒 WooCommerce Setup

1. Install and activate WooCommerce
2. Run the WooCommerce setup wizard
3. The theme auto-detects WooCommerce and loads `woocommerce.css`
4. Custom product cards from `woocommerce/content-product.php` are used automatically
5. Cart count in header updates via AJAX without page reload

**Customizable in `inc/woocommerce.php`:**
- Products per page (default: 12)
- Grid columns (default: 3)
- "Add to cart" button text
- Related products count
- Checkout field visibility

---

## 🧩 Custom Post Types

### Portfolio
- URL: `/portfolio/`
- Taxonomy: `portfolio_category`, `portfolio_tag`
- ACF fields: Client, Year, Services, Live URL, Gallery

### Testimonials
- Admin-only (not public)
- ACF fields: Author, Role, Rating (1–5), Avatar

### Team Members
- Admin-only (not public)
- ACF fields: Job Title, Bio, Social links (LinkedIn, Twitter, GitHub)

---

## 🔧 ACF Fields

Field groups are registered in `inc/acf-fields.php` — no database import needed. Requires the free ACF plugin.

```php
// Example usage in any template:
$heading = starter_get_field( 'hero_heading' );
$image   = starter_get_field( 'hero_image' ); // Returns array with url, alt, width, height

// Falls back to get_post_meta() if ACF is not active:
function starter_get_field( string $field, int|bool $post_id = false ): mixed
```

---

## 🎛️ Theme Customizer

**Appearance → Customize → Theme Colors:**
- Primary color (default: `#4f46e5`)
- Secondary color (default: `#0f172a`)
- Accent color (default: `#f59e0b`)

Color changes output as CSS custom property overrides in `<head>` — no cache needed.

**Footer:** Custom copyright text  
**Social Links:** Facebook, Instagram, Twitter, LinkedIn, YouTube

---

## 🌐 Helper Functions

```php
// Get ACF field with fallback
starter_get_field( 'field_name', $post_id )

// Render SVG icon
echo starter_icon( 'arrow-right' )  // arrow-right|check|star|cart|search|menu|x

// Star rating HTML
echo starter_star_rating( 5 )  // ★★★★★

// Truncate text
echo starter_truncate( get_the_content(), 30 )

// Template output
wp_starter_the_logo()        // Logo or site name
wp_starter_post_meta()       // Date, author, categories
wp_starter_pagination()      // Numbered pagination
wp_starter_breadcrumbs()     // Breadcrumb trail
wp_starter_sharing_links()   // Twitter, Facebook, LinkedIn share buttons
```

---

## 🧱 Gutenberg / FSE

`theme.json` registers:
- 12 color swatches available in all blocks
- 9 font sizes (xs → 5xl)
- 3 font families (Sans, Serif, Mono)
- Content width: 1280px, wide: 1536px
- Button, heading, link, separator block styles

For Full Site Editing, template parts live in `parts/` and block templates in `templates/`.

---

## 🛠️ Scripts

| Action | How |
|---|---|
| Add a new menu | `Appearance → Menus` |
| Add widget | `Appearance → Widgets` |
| Change colors | `Appearance → Customize → Theme Colors` |
| Add CPT | Edit `inc/custom-post-types.php` |
| Add ACF fields | Edit `inc/acf-fields.php` |
| Override WC template | Copy from WooCommerce plugin to `woocommerce/` folder |

---

## 📄 License

GPL v2 or later — in line with WordPress licensing requirements.
