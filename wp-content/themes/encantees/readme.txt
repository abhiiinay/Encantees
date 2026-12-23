=== Encantees ===
Version: 1.3.0
Requires: WordPress 6.3+, PHP 7.4+, WooCommerce 8.0+

Custom WooCommerce theme for Encantees, a perfume house selling its own perfumes (Version 5 "Studio" design).

Home page, top to bottom: hero · gold strip · deal of the day (live countdown) · shop by mood ·
bestsellers · shop by budget (price tabs) · how it changes on your skin · build your duo ·
scent quiz · why Encantees · how it’s made · newsletter · footer.
Royal Navy #0B1F3B + Classic Gold #D4AF37, Manrope headings + Inter body, 1650px max width.


== 1. Install ==

1. Appearance → Themes → Add New → Upload Theme → choose encantees.zip → Install Now → Activate.
2. If you already have a theme folder called "encantees", WordPress asks to
   "Replace current with uploaded". Choose that. (Copy out any edits you made to the old files first.)
3. WooCommerce → Settings → Products → tick "Enable AJAX add to cart buttons on archives" → Save.
   This lets the home page add to cart without reloading.


== 2. Products (Products → Edit) ==

Each product has a new "Scent profile" tab in the Product data box:

  Short name ........ shown on the home page instead of the long title, e.g. "Noir No. 1"
  Subtitle .......... e.g. "Eau de Parfum · 100 ml"
  Small label ....... optional, shown above the name, e.g. a collection name
  One-line pitch .... shown as the scent quiz result
  Top / Heart / Base note + description ... used by "How it changes on your skin"

Example (use your own perfume's notes):
  Short name: [PERFUME NAME]
  Top note: Juniper   — It opens crisp and bright. Juniper berries give a fresh, gin-like lift with a hint of spice.
  Heart note: Sage    — The heart turns warmer and more herbal as sage comes through.
  Base note: Vetiver  — It settles into an earthy, woody vetiver finish that stays close to the skin.

So the moods, quiz and menu find the right products:
  Product tags ........ fresh, woody, floral, spicy, oud        (Shop by mood + quiz)
  Product categories .. men, women, unisex, gifts               (menu + quiz)
Use exactly these slugs (lower case).


== 3. Menus (Appearance → Menus) ==

Create a menu, tick "Main menu (header)" and add Men, Women, Unisex, How it’s made, Gifts, Sale.
(How it’s made is a Custom link: your home page address followed by #how-its-made.)
A menu item called "Sale" turns gold automatically.
Until you assign a menu, the header shows those six links for you.
Footer columns: assign menus to "Footer: Shop", "Footer: Help", "Footer: Company" (optional —
without them the footer lists the pages that exist, like My account and Privacy policy).


== 4. Home page settings (Appearance → Customize → Encantees home page) ==

  Hero ............... magazine cover: top line, big word (empty = site title), sale headline and
                       text, button, quiz link, duo offer, round badge, bottle image.
                       "Inside" is filled in by itself from the "How it changes on your skin" product,
                       and "How it's made" from the How it's made steps.
  Gold strip ......... one message per line — replace [AMOUNT], [N], [X] with your real numbers
  Products ........... how many bestsellers, which product tells the "scent story"
  Newsletter ......... Mailchimp/Brevo form URL, or leave empty and sign-ups are emailed to you
  Contact and social . email, phone, hours, Instagram, Facebook, YouTube, WhatsApp number
  Deal of the day .... which product (must be on sale; automatic = biggest discount), end date,
                       headline and text. No end date = the product's scheduled sale end, or midnight daily
  Duo and Why ........ the two duo perfumes (automatic = bestsellers), duo offer text,
                       the four "Why Encantees" reasons (one per line: Title | Text), seal words
  How it's made ...... heading, text, button and the steps, one per line:
                       Title | Short line | Text | Fact
                       The bottle fills step by step, the cap goes on when it is full and the last step
                       shows "On its way". Replace [XX], [N] and [CITY] with your real facts.
  Footer ............. tagline, giant word, payment methods line
  Show or hide ....... switch any home page section on or off

The hero's "[XX]%", "[DATE]" and "[X]%" are placeholders: change them before going live.


== 5. About us and Contact us pages ==

1. Pages → Add New. Title "About us". In the right sidebar, Page → Template, choose "About Encantees".
   (A page with the slug "about" uses it automatically.) Publish.
2. Pages → Add New. Title "Contact us". Template: "Contact". (The slug "contact" uses it automatically.)
   Publish.
3. Add both to your menus (Appearance → Menus), e.g. the "Footer: Company" menu.

About us:
  The title, facts, quote and gold band are in Customize → Encantees home page → About page.
  The facts take {perfumes} (counts your published products) and {steps} (counts the How it's made steps).
  The four promises are your "Why Encantees" reasons, so you only write them once.
  Your story is the page's own text: write it in the page editor. An outline to start from:
    Encantees began in [YEAR] in [CITY]. [Who started it, and what they could not find when they went
    looking for perfume.]
    [What you set out to make: the kind of scents, who they are for, and what makes them yours.]
    Today every Encantees perfume is still blended, rested and sealed by us before it is sent to you.
  Add a founder or studio photo under About page → Photo beside the story.

Contact us:
  The cards (WhatsApp, email, phone, Instagram) come from Customize → Contact and social. Empty ones are hidden.
  The heading, form topics, quick answers and an optional address are in Customize → Contact page.
  Messages are emailed to "Send messages to", else the Contact and social email, else the admin email.
  Press Reply in your email app to answer the customer. Anything you write in the page editor shows
  under the form (e.g. company or GST details).


== 6. Files ==

  style.css ................ theme header
  functions.php ............ loads the files in /inc
  inc/setup.php ............ theme supports, menus
  inc/enqueue.php .......... CSS, JS, font preload
  inc/template-tags.php .... helpers (products, steps, buttons, defaults)
  inc/customizer.php ....... Customizer settings
  inc/woocommerce.php ...... cart count, −% sale badge, small label + notes on product pages
  inc/product-fields.php ... "Scent profile" product tab
  inc/newsletter.php ....... newsletter form handler (nonce, honeypot, rate limit)
  inc/contact.php .......... contact form handler: emails messages to you (nonce, honeypot, rate limit)
  front-page.php ........... the whole home page: all 12 sections and the product cards, in order,
                             in this one file (the theme has no template-parts folder)
  page-about.php ........... About us page template
  page-contact.php ......... Contact us page template
  header.php, footer.php, page.php, single.php, index.php, 404.php, woocommerce.php
  assets/css/main.css ...... all theme styles (colours are CSS variables at the top)
  assets/css/woocommerce.css shop, product, cart, checkout styles
  assets/js/main.js ........ menu, search, moods, rail, stages, quiz, countdown,
                             budget tabs, duo (adds both to cart), how it's made, contact form, toast
  assets/fonts/ ............ Manrope + Inter (SIL Open Font License)
  assets/img/hero-bottle.webp


== Offers: set them up in WooCommerce too ==

The theme shows your offers; WooCommerce applies them.
  Deal of the day .... put the product on sale (Products → Edit → Sale price). To end the deal on a
                       date, click "Schedule" next to the sale price; the countdown uses that date.
  Build your duo ..... the "extra [X]% off" needs a real rule: a coupon (Marketing → Coupons) or a
                       discount plugin for "buy 2". Then replace [X] in the Customizer text.
  Shop by budget ..... tabs are Under ₹1,000, ₹1,000–₹1,999 and ₹2,000+. A tab with no products is hidden.


== Notes ==

* Newsletter and contact emails need your site to send mail. If test messages never arrive, install an SMTP plugin.
* Change colours in one place: the :root variables at the top of assets/css/main.css.
* Max width: --enc-max (1650px) in the same place.
