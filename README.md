# The Golden Months

Custom WordPress + WooCommerce site for thegoldenmonths.com.

The repo has the same layout as the WordPress folder on the server (`public_html/thegoldenmonths`), but it only tracks our own code. WordPress itself, plugins, uploads and `wp-config.php` live only on the server, so no passwords ever land in this public repo.

| Path | What it is |
| --- | --- |
| `wp-content/themes/goldenmonths/` | The theme |
| `deploy/deploy.sh` | Runs on the server: pulls this repo and copies the theme into the live site |
| `.github/workflows/deploy.yml` | Runs `deploy.sh` on the server after every push to `main` |
| `.cpanel.yml` | Manual alternative from cPanel > Git Version Control |
| `design/` | Approved designs, screenshots, photos, and the list of content still due from the client |

## Editing the site (no code)

Every section on every page is editable in WordPress admin:

- **Page sections**: Pages > open a page. Each section (hero, kits, timeline, reviews, FAQs...) is a block. Click it and change its text, photos, buttons, products and lists in the right-hand panel; the preview updates as you type. Add a section with **+** > "The Golden Months sections", drag to reorder, or remove it.
- **Site-wide text**: Appearance > Customize > The Golden Months. Announcement bar, brand name, footer, contact details (WhatsApp, phone, hours, address), product-page reassurance points, delivery text, pincode messages, the checkout gift option, thank-you steps, and the Google Tag Manager ID.
- **Menus**: Appearance > Menus (Main menu, Footer column 1, Footer column 2, Policy pages).
- **Products**: Products > edit. Name, price, photos, short description and upsells are WooCommerce's own fields; the "Product page sections" box holds the badge, kit switcher, what's inside, how to use, the numbered detail list and questions.
- **Needs (Shop by need)**: Products > Categories. The description is the line under each need.
- **Guides**: Guides (posts). The excerpt is the intro, the featured image is the hero, and the "Guide details" box sets the reviewer and the product shown beside the article.
- **Form sign-ups and messages**: Leads (the prize wheel entries show the name, number, delivery date and prize).
- **Frequently bought together**: on single products (never kits), the product page offers up to 3 more products; adding one or more gives a % off the whole order. Pick the products in "Product page sections" (empty = Linked Products > Cross-sells). Turn it on or off, and set the % and wording, in Customize > The Golden Months > Bought-together offer.
- **Prize wheel popup**: Customize > The Golden Months > Prize wheel popup. Text, delay, and the prizes as `Label | coupon code | chance`. Each code must exist under Marketing > Coupons. It uses the same WhatsApp form as the Hospital bag list page, gives one prize per phone number, and applies the won code to the bag automatically.
- **Coupons** (including the code printed in the kit booklet): Marketing > Coupons.

First run on a new install: Appearance > Golden Months setup > "Create starter content" (or `wp gm setup`). It builds the pages from the design, menus, categories and the 8 products, and never overwrites anything that already exists.

The full catalogue from the current store (10 products with prices, sizes, product details and all photos) is in `inc/seed/catalog.json`; `wp gm import-catalog` creates missing products and updates the rest. Kits keep the photos chosen for the design.

Customer reviews from the current store are in `inc/seed/reviews.json`; `wp gm import-reviews` adds them as product reviews with the customer photos (safe to run again). They show on product pages, as stars on product cards, in the homepage Reviews block and as one quote in the bag.

GST: `wp gm upgrade` turns on taxes with an 18% GST rate added on top of the shown prices, and turns on cash on delivery. The line under prices is in Customizer > The Golden Months > Checkout.

Policies: the four policy texts from the current store are in `inc/seed/policies.json`; `wp gm import-policies` writes them into the policy pages (overwriting their text) and links privacy and terms at checkout.

SEO is built into the theme (inc/seo.php): page titles and descriptions (a "Search and sharing" box on pages, guides and products; home page in Customizer > Search and sharing), canonical links, Open Graph tags, and schema.org data (Organization, WebSite, BreadcrumbList, Article, FAQPage, plus brand on WooCommerce's Product). It turns itself off if Rank Math, Yoast, SEOPress or All in One SEO is active. The sitemap is WordPress's own /wp-sitemap.xml (bag, checkout, account and wishlist left out); it appears once search engines are allowed.

After deploying a new version, run `wp gm upgrade` (also on that setup screen). It applies content changes between versions, such as renaming "&" to "and" and adding the prize coupons, and is safe to run again.

## Plugins

WooCommerce, plus Razorpay (payments), Shiprocket (shipping and tracking), Rank Math (SEO) and WP Mail SMTP (email delivery). Wishlist, pincode check, reels, forms and GA4/Meta/Ads tracking events are built into the theme, so they need no plugins.

## Tracking

Set the GTM container ID in the Customizer. The theme pushes GA4-format ecommerce events to the dataLayer: `view_item`, `add_to_cart`, `add_to_wishlist`, `view_cart`, `begin_checkout`, `purchase` (once per order), `generate_lead` and `video_play`. Point GA4, Meta Pixel and Google Ads tags at them inside GTM.
