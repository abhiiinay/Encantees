# Encantees — WooCommerce theme

A custom WordPress + WooCommerce theme for **Encantess**, a perfume house that sells its own perfumes.
It covers the whole store: home page, shop, product pages, cart, checkout and thank-you page. It also
adds two admin pages for the shop owner: **Deal of the day** and **Orders**.

> **Version 1.8.10** · Tested on WordPress 7.2, WooCommerce 11.4.1 and PHP 8.3

> **Name check:** the logo says **ENCANTESS**, while the theme, its texts and the current Site Title
> say **Encantees**. Confirm the spelling with the client before launch (see [Before launch](#before-launch)).

---

## Contents

- [At a glance](#at-a-glance)
- [Features](#features)
- [Requirements](#requirements)
- [Installing and updating](#installing-and-updating)
- [Setting up the store](#setting-up-the-store)
- [Adding perfumes](#adding-perfumes)
- [Where to change things](#where-to-change-things)
- [How the theme is built](#how-the-theme-is-built)
- [Moving the site](#moving-the-site)
- [Troubleshooting](#troubleshooting)
- [Before launch](#before-launch)
- [Changelog](#changelog)
- [Credits and licence](#credits-and-licence)

---

## At a glance

| | |
|---|---|
| Client | Encantess, a perfume house selling its own perfumes |
| Built by | [YOUR COMPANY] |
| Theme folder | `wp-content/themes/encantees` |
| Local development | WAMP, `C:\wamp64\www\encantees` → `http://localhost/encantees` |
| Client prototype | `https://encantess.digibeat.in` (WooCommerce "Coming soon" mode, shared with a private link) |
| Design | "Studio" design: Royal Navy `#0B1F3B`, Classic Gold `#D4AF37`, cream `#F5F1E8` |
| Fonts | Manrope (headings), Inter (body), self-hosted |
| Page width | 1650px maximum |

---

## Features

**Home page** (`front-page.php`, sections in order): hero · gold strip · bestsellers · deal of the day
with a live countdown · how it changes on your skin (when a product has a scent story) · build your duo ·
how it's made · scent quiz · newsletter. Shop by mood, shop by budget and why Encantees are still in the
theme but off by default (worth switching on once there are around eight perfumes or more). Each
section can be switched on or off in Customize → Encantees home page → Show or hide sections.
Build your duo fills itself from the bestsellers when no pair is picked, and then leaves out the
deal-of-the-day perfume so the same bottle isn't shown twice in a row.

**Hero, two styles** (Customize → Encantees home page → Hero → Hero style):
- **Scenes** (default): one full-screen scene per perfume, built from the product itself (short name,
  pitch, notes, live price, AJAX Add to cart). Long product names are shortened for the big name
  ("Deniz Eau de Parfum 50ml" → "Deniz"), and the text sizes follow the screen height, so the hero
  always fits.
  Smooth on phones and tablets: changes animate only position, scale, turn and opacity; the bottle,
  glow, background and light burst are their own layers (drawn once, then moved); the smoke and beams
  are soft gradients, not live blur; below 1100 px the petals lose their blur, the bottle its reflection
  and the header its frosted glass (it is 97% solid); the bottle pictures are decoded after load.
  Each change is a GSAP timeline (`assets/js/scenes.js`): the old bottle slides and turns away while a
  burst of light grows from it, the background crossfades under the light, the next bottle rises in
  with a little scale and turn, the name builds letter by letter, the notes, price and buttons follow,
  then the petals, droplets or slices drift in, far ones first. A new change finishes the running one,
  so timelines never overlap. The first scene comes in the same way when the page opens.
  Between changes the bottle floats, the particles drift, the glow breathes and the outlined name
  slides; on desktop the scene leans with the mouse, and scrolling down lifts it gently (ScrollTrigger).
  Autoplay holds each perfume for 3 seconds once it has landed (Customizer: 3–15), has a pause button
  (which stops all motion), stops off screen and in background tabs, and pauses while a keyboard user
  moves through the hero. Arrows, the collection list, the progress lines, swipe or drag and the arrow
  keys all change perfume. Reduced motion: a plain fade, no autoplay, nothing floats.
  GSAP and ScrollTrigger (3.15.1) are shipped in `assets/js/vendor/` and load only on the home page
  when the Scenes hero is on.
- **Magazine cover**: the earlier hero (big word, sale headline, bottle, quiz and duo links).

Scene styles: **Dark plum** (smoke, rose petals, gold sparks), **Deep sea** (light beams, droplets),
**Morning light** (orange slices, tea leaves, zest; navy text), **Navy and gold**. Picked from the notes
unless set per product. A product's background photo replaces the drawn scene.

**Shop, category and mood pages:** "who it's for" filters, mood list, sorting, a featured perfume tile,
a scent quiz band between the rows, "Show more" loading and a promises strip.

**Product page:** picture gallery (thumbnails, arrows, swipe), size buttons with their own prices,
quantity stepper, Add to cart and Buy now, WhatsApp question link, the notes timeline ("How it changes
on your skin"), details, the "Made by Encantees" panel, reviews, "You may also like" and a buy bar on
phones.

**Fade-ins:** on every page except the cart, checkout and account, sections, cards and grid items below
the first screen fade up as they scroll into view; items that arrive together (a row of cards) follow
one another, and cards added by "Show more" fade in too. The top of the shop, product, About and Contact
pages fades in as the page opens (CSS only). The fade uses the CSS `translate` property and its classes
are removed when it ends, so hover lifts are untouched. Nothing is hidden without JavaScript or for
reduced motion. The list of what fades is `selectors` in `initReveal()` in `assets/js/main.js`.

**Cart:** one card per perfume, quantities that save by themselves, coupon, navy order summary,
free-shipping progress (only when a free-shipping rule exists), suggestions and a checkout bar on
phones.

**Duo offer:** with 2 or more perfumes in the cart, the theme takes the duo discount (5% by default)
off the order as its own line, "Duo offer (5% off)". It shows in the cart, at checkout, in the order and
in the emails. With one perfume, the cart says "Add one more perfume and get 5% off your order". Change
the % in Customize → Encantees home page → Duo and Why → Duo discount; 0 switches it off and hides every
duo offer line on the site.

**Live values in texts:** Customizer texts can use words in curly brackets that fill themselves in from
the store, so the site never shows a number that isn't true:

| Word | Becomes |
|---|---|
| `{max_off}` | the biggest discount among perfumes on sale |
| `{sale_end}` | the date that sale ends (the product's scheduled sale end) |
| `{free_shipping}` | the free-shipping minimum from WooCommerce → Settings → Shipping |
| `{duo_off}` | the duo discount |

A sentence whose value doesn't exist is left out by itself. With nothing on sale, the hero shows "Our own
perfumes, from Kozhikode." and "Shop the collection" instead of the sale headline.

**Checkout:** no account or login, everything on one page.
- **Order of fields:** email and phone, then name, address, PIN code and city, then state.
- **PIN code helper:** after 6 digits, shows the area under the field and fills in City and State.
- **Payments:** works with any payment plugin.

**Thank-you page:** the customer's name, their order number, what they bought and where it's going,
plus a WhatsApp link.

**Scent quiz:** three questions (who it's for, the vibe, the budget) on the home page, and in the
shop's quiz band. On a category page, the band only picks from that category.

**Admin: Deal of the day:** one page to choose the deal perfume, its deal price (which becomes the
WooCommerce sale price), the end time and the wording.

**Admin: Orders** (right below Deal of the day):
- **The list:** each order with customer, phone (call or WhatsApp), address, items, gift message and a
  payment hint, e.g. "Collect ₹2,199 in cash on delivery".
- **Mark completed:** one button once an order is sent.
- **Delete:** moves an order to the Bin after a small confirm box under the button (Cancel or Move to bin), with an Undo in the message. The Bin tab
  appears while it holds orders; there, **Restore** brings an order back with its old status and
  **Delete permanently** removes it (asked first). Stock levels and order numbers are left alone.
  Only users who can delete orders (shop managers, administrators) see these buttons.
- **Settings box:** where new-order emails go, customer emails on/off, guest checkout, phone required,
  order number prefix and next number.
- **Email check:** a test email and a log of the last emails with any error.

**Order numbers:** ENC-1001, ENC-1002… everywhere customers and the shop see them. The WordPress ID stays
behind the scenes.

**Brand:**
- **Header:** the cream logo.
- **Footer:** the logo's shape as the big wordmark.
- **Emails:** the gold logo, and emails in navy and cream.
- **Browser tab:** a gold "E" favicon.

---

## Requirements

| | Minimum | Tested |
|---|---|---|
| WordPress | 6.3 | 7.2 |
| WooCommerce | 8.0 | 11.4.1 |
| PHP | 7.4 | 8.3 (use 8.3 on the server) |

**Plugins:**

| Plugin | Status | Why |
|---|---|---|
| WooCommerce | Required | The store |
| WP Mail SMTP | Recommended, set up | Delivers order emails through a real mailbox (Gmail with an App Password) |
| Razorpay for WooCommerce | Waiting for the client's account and keys | Online payments. Keep it **deactivated** until the keys are entered, or it prints PHP warnings on product pages |
| WPForms | Installed, not used by the theme | The Contact page has its own form |

---

## Installing and updating

**First install:** zip the `encantees` theme folder, then go to Appearance → Themes → Add New →
Upload Theme → Activate.

**Updates** come as zips that contain **only the changed files**, already in their place:

```
wp-content/themes/encantees/...
```

Extract the zip over the site's main folder, or upload the files with File Manager or FTP, and allow it
to overwrite. Files use Windows (CRLF) line endings.

- Browsers pick up changed CSS and JS straight away: each file's address includes its last-changed time.
- If an old `template-parts/` folder exists in the theme, it's unused and can be deleted.
- `assets/img/logo-white.webp` is a spare white logo (the header now uses the cream one). Safe to keep or delete.

---

## Setting up the store

Work through these once, on each site:

1. **Settings → General:** set Timezone to **Kolkata**, or the deal countdown ends at the wrong hour.
2. **Settings → Permalinks:** choose **Post name**, then Save.
3. **WooCommerce → Settings → Products:** tick "Enable AJAX add to cart buttons on archives".
4. **WooCommerce → Settings → Shipping:** create a zone for India. Add a **Free shipping** method with a minimum order amount if you want the cart's free-shipping bar.
5. **WooCommerce → Settings → Payments:** keep **Cash on delivery** on until Razorpay is ready. At least one method must be on, or nobody can order.
6. **WP Mail SMTP:** use **Other SMTP**: `smtp.gmail.com`, port `587`, TLS, the Gmail address as the username and a Gmail **App Password** (not the normal password). Tick **Force From Email**.
7. **Orders (admin menu) → right-hand box:**
   - "Email every new order to" the client's address.
   - Tick **Customers must give a phone number**.
   - Check that "buy without an account" is ticked.
   - Click **Send a test email**.
8. **Appearance → Menus:** assign "Main menu (header)" and the three footer menus.
9. **Pages:** create **About us** (template "About Encantees") and **Contact us** (template "Contact"). Leave the **Cart** and **Checkout** pages as they are: the theme shows its own layout whatever they contain.

The first time version 1.7.0 or later loads, the theme makes two changes once:
- **Guest checkout:** switched on.
- **Email colours:** WooCommerce's emails get the brand colours, if they still had WooCommerce's purple.

Both stay editable afterwards.

---

## Adding perfumes

**Categories and tags:** the menu, filters, mood panels and quiz rely on these slugs. Use them exactly, in lower case.

| | Slugs |
|---|---|
| Product categories | `men`, `women`, `unisex`, `gifts` |
| Product tags (moods) | `fresh`, `woody`, `floral`, `spicy`, `oud` |

**Products → Edit → Product data → Scent profile tab:**

| Field | Used for |
|---|---|
| Short name | Cards and the home page, instead of the long title |
| Subtitle | e.g. "Eau de Parfum · 50 ml". The ml also gives the price per 10 ml |
| Small label | Optional line above the name |
| One-line pitch | Quiz result and the line under the product price |
| Top / Heart / Base note + description | Card notes and the notes timeline. With no notes, there's no timeline |
| Best worn | Day, Evening, Night |
| Season | e.g. "Autumn · Winter" |
| Ingredients | The box list, under "Ingredients" |

**Products → Edit → Product data → Home page scene tab** (Scenes hero):

| Field | Used for |
|---|---|
| Show in the hero | Automatic, Yes or No. With none set to Yes, the first six perfumes show (menu order) |
| Scene style | Automatic (from the notes) or one of the four styles |
| Bottle cut-out | Transparent PNG or WebP of the bottle, about 700 × 1300 px. Empty: the theme's own cut-out for that name (`assets/img/scenes/<name>.webp`), else the product photo |
| Background photo / Phone background | Optional photos that replace the drawn scene (wide about 2400 × 1350, tall about 1080 × 1920, under about 400 KB each) |

**Notes from attributes instead:** add attributes named **Top Notes**, **Heart Notes** and **Base Notes**
(values like `Plum | Raspberry | Bergamot`). If both are filled in, the Scent profile fields win. Any
other attribute ticked "Visible on the product page" (e.g. Concentration) is listed under "Details".

**Other product settings:**
- **Sizes:** make it a Variable product with a "Size" attribute (20 ml, 50 ml, 100 ml), "Used for variations", and a price for each size.
- **Featured:** the ★ in Products → All products puts it big at the start of the shop.
- **You may also like:** Linked Products → Upsells. Otherwise WooCommerce picks related perfumes.
- **Deal price** for a perfume with sizes: set each size's sale price under Variations.

---

## Where to change things

| What | Where |
|---|---|
| Home page sections, texts, hero, strip, footer | Appearance → Customize → Encantees home page |
| Show or hide home sections (and the quiz) | … → Show or hide sections |
| Shop page heading, featured perfume, promises | … → Shop page |
| Product page lines, delivery/returns, "Made by" panel | … → Product page |
| About and Contact page content | … → About page / Contact page |
| Contact details, WhatsApp, social links | … → Contact and social |
| Deal of the day | **Deal of the day** in the admin menu (or the Customizer) |
| Orders, order emails, phone required, guest checkout, order numbers | **Orders** in the admin menu, right-hand box |
| Logo (overrides the theme's) | Customize → Site Identity → Logo |
| Favicon (overrides the "E") | Customize → Site Identity → Site Icon |
| Email header image (overrides the theme's) | WooCommerce → Settings → Emails |
| Products per page before "Show more" | Customize → WooCommerce → Product catalog |
| Colours and page width | `:root` variables at the top of `assets/css/main.css` |

The shop owner's guide with every setting explained is `readme.txt` in the theme folder.

---

## How the theme is built

### Files

```
encantees/
├── style.css              theme header (version)
├── functions.php          version constant, loads /inc
├── front-page.php         the whole home page, all sections, in one file
├── woocommerce.php        product page, shop, category and mood pages
├── page.php               pages; Cart and Checkout get the Encantees layout
├── page-about.php         About us template
├── page-contact.php       Contact us template
├── header.php · footer.php · single.php · index.php · 404.php
├── inc/
│   ├── setup.php          theme supports, menus, favicon
│   ├── enqueue.php        CSS, JS, font preload
│   ├── template-tags.php  helpers, Customizer defaults, icons, scent quiz questions and data
│   ├── customizer.php     Customizer settings
│   ├── woocommerce.php    shop cards, sale badge, featured perfume, Buy now, "From ₹…"
│   ├── product-fields.php "Scent profile" product tab
│   ├── scenes.php         Scenes hero: perfumes, styles, drawn petals and light, "Home page scene" tab
│   ├── cart-checkout.php  cart, checkout and thank-you layout, checkout fields, PIN code lookup
│   ├── admin-deal.php     Deal of the day admin page
│   ├── admin-orders.php   Orders admin page, order email settings, email check, email logo
│   ├── order-numbers.php  ENC-1001 order numbers
│   ├── newsletter.php     newsletter form handler
│   └── contact.php        contact form handler
├── assets/
│   ├── css/main.css       site styles (colour variables at the top)
│   ├── css/woocommerce.css shop, product, cart, checkout styles
│   ├── js/main.js         front-end behaviour (no build step)
│   ├── js/scenes.js       Scenes hero motion (GSAP)
│   ├── js/vendor/         GSAP + ScrollTrigger 3.15.1
│   ├── js/admin-scene.js  picture buttons on the Home page scene tab
│   ├── fonts/             Manrope and Inter (WOFF2) with licences
│   └── img/               logos, favicon, hero bottle, scenes/ bottle cut-outs
├── readme.txt             shop owner's guide
└── README.md              this file
```

### Conventions

- **No WooCommerce template overrides.** Everything is done with WooCommerce's hooks and filters plus CSS, so WooCommerce updates don't leave outdated template copies behind.
- **Classic cart and checkout.** `page.php` always renders `[woocommerce_cart]` and `[woocommerce_checkout]`, even when the pages contain WooCommerce's blocks. The classic checkout works with every payment plugin and can be fully styled.
- **No template parts.** The home page lives entirely in `front-page.php`.
- **Naming:**
  - Functions: `encantees_`
  - CSS classes: `enc-`
  - Customizer settings: `enc_*`, read with `encantees_mod()`, defaults in `encantees_defaults()`
  - Options: `encantees_*`
  - Product and order fields: `_enc_*`
- **Releasing a version:** bump the version in `style.css`, `ENCANTEES_VERSION` in `functions.php` and `readme.txt`.
- **Translations:** text domain `encantees`.
- **Security:**
  - Admin and front-end forms use nonces and capability checks, and all output is escaped.
  - The newsletter and contact forms add a honeypot field and a rate limit.

### What the theme stores

| Where | Keys | Purpose |
|---|---|---|
| Options | `encantees_store_setup` | One-time setup has run |
| | `encantees_order_prefix`, `encantees_order_next`, `encantees_order_numbers_ready` | Order numbers |
| | `encantees_mail_log` | Last 12 emails for the email check |
| | `encantees_counts_ver` | Cache key for shop filter counts |
| Product meta | `_enc_short_name`, `_enc_subtitle`, `_enc_brand`, `_enc_pitch`, `_enc_top_note` … `_enc_base_desc`, `_enc_best_worn`, `_enc_season`, `_enc_ingredients` | Scent profile tab |
| | `_enc_scene_show`, `_enc_scene_style`, `_enc_scene_bottle`, `_enc_scene_bg`, `_enc_scene_bg_phone` | Home page scene tab (pictures as attachment IDs) |
| Order meta | `_enc_order_number`, `_enc_order_seq` | ENC-1001 number and its counter value |
| Transients | `enc_pin_{PIN}` (30 days), `enc_pin_rl_{hash}` (10 min) | PIN code answers and the lookup rate limit |
| Theme mods | `enc_*` | Customizer settings (pictures are saved as attachment IDs) |

### Outside services

- **India Post PIN code directory** (`api.postalpincode.in`): called by the server, never the visitor's browser.
  - Answers are kept for 30 days.
  - Each visitor is limited to 40 lookups per 10 minutes.
  - If the service is down, checkout works normally without the area line.
- **WhatsApp** (`wa.me`): plain links only.
- **Nothing else.** Fonts and images are served from the theme itself.

---

## Moving the site

The theme contains **no fixed web addresses**. Links, pictures, fonts, the logo, favicon and email logo
are all built from the site's current address. A move from one address to another was tested: no page
pointed to the old address afterwards.

WordPress itself saves the site address in the **database**, so move with a tool that replaces it
everywhere, including inside saved settings:

- **Recommended:** All-in-One WP Migration or Duplicator (export, then import on the new site).
- **By hand:** copy the files and import the database. Then run **Better Search Replace** (or `wp search-replace`) from the old address to the new one, e.g. `http://localhost/encantees` → `https://encantess.digibeat.in`.
- **Never** find-and-replace inside the `.sql` file in a text editor: it breaks saved settings.

**After moving:**

1. **PHP:** set **PHP 8.3** for the domain (cPanel → MultiPHP Manager). Under MultiPHP INI Editor set:

   | Setting | Value |
   |---|---|
   | `memory_limit` | `512M` |
   | `max_execution_time` | `300` |
   | `upload_max_filesize` | `256M` |
   | `post_max_size` | `256M` |

2. **Site address:** Settings → General must show the new address for both the WordPress Address and the Site Address.
3. **`.htaccess`:** Settings → Permalinks → Save. Then check that `.htaccess` matches a site at the top of its domain:

   ```apache
   # BEGIN WordPress
   <IfModule mod_rewrite.c>
   RewriteEngine On
   RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
   RewriteBase /
   RewriteRule ^index\.php$ - [L]
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule . /index.php [L]
   </IfModule>
   # END WordPress
   ```

4. **Test:** Orders → Send a test email, then place one cash-on-delivery order.

**Keeping the prototype private:**

| Do on the prototype | Undo when going live |
|---|---|
| Upload `robots.txt` (`Disallow: /`) to the subdomain's main folder | Delete it |
| Settings → Reading → tick "Discourage search engines" | Untick it |
| WooCommerce → Settings → Site visibility → **Coming soon** + "Share your site with a private link"; send that link to the client | Set Site visibility to **Live** |

---

## Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| **503 "Service Unavailable"** on wp-admin after a move | PHP ran out of resources on the heavy admin page, or the PHP version is wrong | Set PHP 8.3 and the limits above, fix `.htaccess`, then check cPanel → Errors (or `error_log`) for the exact error |
| Inner pages (shop, products, cart) show 404 after a move | `.htaccess` still has `RewriteBase /encantees/` from WAMP | Use the `.htaccess` above, or Settings → Permalinks → Save |
| A "Coming soon" page instead of the site | WooCommerce Site visibility is Coming soon | Log in to see the site, or share the private link |
| Order emails don't arrive | The hosting doesn't deliver WordPress mail | Set up WP Mail SMTP; Orders → Email check shows "Sent" or "Failed" with the error |
| "SMTP Error: Could not connect to SMTP host" | The SMTP **Host** field holds an email address | Host must be `smtp.gmail.com`; the Gmail address goes in **Username** |
| Pictures broken in emails sent from WAMP | Gmail can't reach `localhost` addresses | Normal on a local site; they load once the site is on a real domain |
| PHP warnings from `woo-razorpay` on product pages | Razorpay is active but its settings were never saved | Enter the keys and Save, or keep the plugin deactivated |
| Deal countdown ends at 5:30 am | The site's timezone is UTC | Settings → General → Timezone → Kolkata |
| Order numbers seem to skip | The missing order has another status (e.g. Completed or Waiting for payment) | Check the **All** tab on the Orders page |
| Checkout fields out of order (Phone at the bottom) | WooCommerce 11 moves the phone field | Fixed in 1.7.2; make sure the theme is up to date |

---

## Before launch

- [ ] **Brand spelling:** confirm Encantess vs Encantees. Then update **Settings → General → Site Title**, which feeds the hero, copyright, emails and coming soon page, plus any theme texts.
- [ ] **Placeholders:** the home and product pages fill in their numbers themselves. Still to replace in the Customizer: `[YEAR]`, `[FOUNDER NAME]` and the quote on the About page, and `[N]` hours on the Contact page. Texts saved in the Customizer before 1.8.3 keep their old wording: check the hero, gold strip and delivery lines.
- [ ] **Razorpay:**
  - The client creates a Razorpay account and completes KYC (business PAN, bank account, GST if registered).
  - Enter the **live** keys, save, and check the webhook in the Razorpay Dashboard.
- [ ] **Policy pages:** add Terms, Privacy, Refund/Cancellation and Shipping pages. Razorpay usually checks the site for these during KYC.
- [ ] **Shipping:** set real rates and the free-shipping minimum.
- [ ] **Test orders:** delete them, then Orders → Next number → `1001`.
- [ ] **Make it public:**
  - Remove `robots.txt`.
  - Untick "Discourage search engines".
  - Set Site visibility to **Live**.
- [ ] **HTTPS:** switch it on for the live domain.
- [ ] **Final test:** place one real order and refund it.

---

## Changelog

| Version | Changes |
|---|---|
| 1.8.10 | Orders page: Delete and Delete permanently ask in a small drop-down box under the button (Cancel, or the red confirm button; Esc or a click elsewhere closes it) instead of the browser's pop-up |
| 1.8.9 | Orders page: Delete (to the Bin, with Undo), a Bin tab with Restore and Delete permanently. Founded year 2026 and "We reply within 24 hours" as defaults; the shop's Show more bar hides once every perfume is shown |
| 1.8.8 | Leaner home page: shop by mood, shop by budget and why Encantees off by default (still in Show or hide sections); bestsellers moved up under the gold strip, how it's made before the quiz, scent quiz on pearl. Build your duo, when filled automatically, leaves out the deal-of-the-day perfume. Product photos in cards (bestsellers, shop, related, duo, budget) sit at 88% of the card, and each card takes the photo's own background colour so no edge shows. Scent quiz result no longer shows "&amp;hellip;" after a shortened description |
| 1.8.7 | Smoother hero changes on phones and tablets (no animated filters, layers drawn once, no live blur, no reflection or frosted header below 1100 px, bottles decoded after load). Type and size label removed from above the name |
| 1.8.6 | Fade-in animations on scroll for the home sections, shop, product, About, Contact, blog and footer; the top of inner pages fades in on load. Cart, checkout and account left still; off for reduced motion |
| 1.8.5 | Scenes hero rebuilt with GSAP to the brief: slide-out and turn, background crossfade through the light burst, bottle reveal with scale and turn, name letter by letter, staggered notes, particles in by depth; constant float and drift, mouse lean and scroll parallax; entrance on page load. Autoplay every 3 s with a pause button and no pause on hover. Hero fits the screen height (also with the admin bar): short names, type and size above the name, two-line description. Theme cut-outs found for longer product names. Front particles kept clear of the bottle |
| 1.8.4 | Scenes hero: one full-screen scene per perfume with the light-burst change from the reel, four drawn scene styles picked from the notes, collection list, arrows, swipe, arrow keys, autoplay with pause, mouse lean, phone and tablet layouts, reduced-motion fade. "Home page scene" product tab (show, style, bottle cut-out, background photos). Hero style switch in the Customizer; the magazine cover stays as the other choice. Bottle cut-outs for Kenzar, Deniz and Zest |
| 1.8.3 | Real values on the home and product pages: 7-day returns, dispatch in 1–2 working days, Kozhikode; sale %, sale end, free-shipping minimum and duo % fill themselves in, and sentences without a value drop out. Hero switches to a collection headline when nothing is on sale. Duo offer applied automatically (5% off 2+ perfumes) with a one-perfume hint in the cart. My account removed from the header and the Contact page |
| 1.8.2 | Scent quiz works inside the shop page band (3 steps, match, add to cart); quiz questions and data shared with the home page |
| 1.8.1 | Removed the duration bars and labels from the notes timeline |
| 1.8.0 | Header logo in cream `#F5F1E8`; gold "E" favicon (tab, admin, phone home screen) |
| 1.7.7 | White header logo |
| 1.7.6 | Add to cart button without the amount; header height back to normal |
| 1.7.5 | Taller header (undone in 1.7.6) |
| 1.7.4 | Encantess logo in the header, footer wordmark and order emails |
| 1.7.3 | ENC-1001 order numbers, with search, tracking and settings |
| 1.7.2 | Checkout field order fixed for WooCommerce 11; PIN code helper; "phone required" setting; State dropdown fix |
| 1.7.1 | Email check on the Orders page (SMTP status, test errors, log of recent emails) |
| 1.7.0 | Cart, checkout and thank-you pages; checkout without an account; Orders admin page; order email settings; branded emails |
| 1.6.1 | Deal of the day placed between Comments and WooCommerce in the admin menu |
| 1.6.0 | Deal of the day admin page (deal price becomes the sale price) |
| 1.5.1 | Notes and details read from product attributes; Kenzar bottle in the hero |
| 1.5.0 | New shop page and product page |
| Earlier | Home page ("Studio" design), About us and Contact us pages, header and footer |

---

## Credits and licence

- **Theme:** GNU General Public License v2 or later.
- **Fonts:** Manrope and Inter, SIL Open Font License (licence files in `assets/fonts/`).
- **PIN code data:** India Post, through `api.postalpincode.in`.
- **Animation:** GSAP and ScrollTrigger by GreenSock (Webflow), free under the GSAP Standard License, commercial use included (https://gsap.com/standard-license).
- **Platform:** built for WordPress and WooCommerce.
