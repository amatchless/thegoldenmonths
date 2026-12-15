# The Golden Months: website design

Approved page designs for the custom WordPress + WooCommerce theme that will replace the current Nushop store at thegoldenmonths.com. This folder is the reference for the theme build. The theme itself is not started yet.

## What's here

| Folder | Contents |
| --- | --- |
| `pages/` | Every page as a standalone HTML mockup. Open any file in a browser. Images load from `images/`, fonts from Google Fonts. |
| `screenshots/` | Full-page JPEG of every mockup, for browsing on GitHub without opening HTML. |
| `images/` | Product and lifestyle photos from the client's own shoot, cropped for the site. `six-weeks-*` are rejected alternatives for the homepage timeline, kept for reference only. |
| `review/` | Review screenshots from the design rounds (homepage desktop and phone, hero fixes). |
| `source/site-pages/` | Python that generates the 16 inner pages (`build.py`, then `measure.py` for frame heights). Edit here rather than hand-editing 32 HTML files. |
| `source/canvas/` | The design canvas files exactly as published (`*.dc.html` plus `canvas.json`). Image paths there point at the canvas's own storage, so use `pages/` to view them. |
| `data/products-from-current-site.json` | The 8 products scraped from the current store, with descriptions. |

## Pages

Each page has a desktop design (1440 wide) and a phone design (390 wide, `-phone`). The homepage phone layout is in `review/homepage-mobile-full.png`.

| Area | Page | File |
| --- | --- | --- |
| Home | Homepage | `Home.html` |
| Shop | Shop by need | `Shop.html` |
| Shop | Product page (Basic Maternity Kit) | `Product.html` |
| Shop | Gift a mother | `GiftAMother.html` |
| Checkout | Bag | `Cart.html` |
| Checkout | Checkout | `Checkout.html` |
| Checkout | Order confirmed | `OrderConfirmed.html` |
| Account | Sign in or create an account | `SignIn.html` |
| Account | My account | `Account.html` |
| Account | Track my order | `TrackOrder.html` |
| Account | Wishlist | `Wishlist.html` |
| Content | Our story | `OurStory.html` |
| Content | Hospital bag list | `HospitalBag.html` |
| Content | Guides | `Guides.html` |
| Content | Guide post (how to take a sitz bath) | `GuidePost.html` |
| Content | Help: FAQs and contact | `Help.html` |
| Content | Policy page (shipping and delivery; shared layout for all policies) | `Policy.html` |

Note: on phone screenshots the sticky "Add to bag" bar shows partway down the page. That is the screenshot tool capturing a fixed bar, not part of the layout.

## Design system

- Palette (blush pink and gold): page `#FDF6F3`, blush band `#F6DFDF`, hairline `#EBCFCF`; text cocoa `#4B3030`, `#6E5050`, muted `#745959`; gold `#C9A04E` for buttons (cocoa text, hover `#D4AE5E`) and the timeline; gold ink `#7F6020` for labels and links on light backgrounds; dark bands cocoa `#4B3030` with blush text and light gold `#D9B76A` labels. All text pairs pass 4.5:1.
- Type: Cormorant Garamond (headings, matching the printed booklet) and Figtree (body), weights 400 and 500, tabular figures for prices.
- Rules: sentence-case labels (no uppercase tracked eyebrows), no italic in headlines, three text roles, 4px spacing grid, phone navigation collapses to a menu button.
- Imagery: the client's real product photography. Illustration styles (watercolour, route map) and the homepage video were tried and dropped.

## Waiting on the client

Text in `[square brackets]` in the mockups is a placeholder. Before launch we need:

- **Ratings and reviews**: star ratings, review counts and real buyer reviews (to come from WooCommerce product reviews).
- **Kit contents**: Basic Kit items 6 and 7, and the full Premium Kit list.
- **Delivery times**: confirm the delivery estimate (the old site says 3 to 6 days).
- **Prices**: confirm MRPs and strike-through prices, and the "inclusive of all taxes" line.
- **Founder story**: two or three paragraphs in Namita's own words.
- **Medical review**: reviewer name and qualification for the guides, final wording for the sitz bath guide and hospital bag list (including C-section notes).
- **Policies**: legal text for shipping, returns, privacy and terms.
- **Missing product photos**: hand and facial wipes, Epsom bath salt.
