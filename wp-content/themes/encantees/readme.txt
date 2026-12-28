=== Encantees ===
Version: 1.8.10
Requires: WordPress 6.3+, PHP 7.4+, WooCommerce 8.0+

Custom WooCommerce theme for Encantees, a perfume house selling its own perfumes (Version 5 "Studio" design).

Home page, top to bottom: hero (scenes or magazine cover) · gold strip · bestsellers · deal of the day
(live countdown) · how it changes on your skin · build your duo · how it’s made · scent quiz · newsletter · footer.
Shop by mood, shop by budget and why Encantees are off by default; switch them on in
Appearance → Customize → Encantees home page → Show or hide sections.
Royal Navy #0B1F3B + Classic Gold #D4AF37, Manrope headings + Inter body, 1650px max width.


== 1. Install ==

1. Appearance → Themes → Add New → Upload Theme → choose encantees.zip → Install Now → Activate.
2. If you already have a theme folder called "encantees", WordPress asks to
   "Replace current with uploaded". Choose that. (Copy out any edits you made to the old files first.)
3. WooCommerce → Settings → Products → tick "Enable AJAX add to cart buttons on archives" → Save.
   This lets the home page add to cart without reloading.


== 2. Products (Products → Edit) ==

Each product has a new "Scent profile" tab in the Product data box:

  Short name ........ shown on the home page and shop cards instead of the long title, e.g. "Noir No. 1"
  Subtitle .......... e.g. "Eau de Parfum · 100 ml". The "100 ml" also gives the price per 10 ml.
  Small label ....... optional, shown above the name, e.g. a collection name
  One-line pitch .... the scent quiz result, and the line under the price on the product page
  Top / Heart / Base note + description ... the notes on cards and the "How it changes on your skin"
                      timeline on the product page (no notes, no timeline)
                      Or use attributes instead: Product data → Attributes → Add new, named
                      "Top Notes", "Heart Notes" and "Base Notes" (values: Plum | Raspberry | Bergamot).
                      When both are filled, the Scent profile fields win. Cards show the first note of each.
  Best worn ......... tick Day, Evening and/or Night. Unticked times are crossed out. None ticked hides it.
  Season ............ e.g. "Autumn · Winter". Empty hides it.
  Ingredients ....... the list printed on the box, shown under "Ingredients". Empty hides it.

The product page also uses:
  Description ........ the big text box at the top of the product editor ("About this perfume")
  Product gallery .... the extra pictures (thumbnails, arrows, swipe on phones)
  Sizes .............. make the product "Variable product", add an attribute "Size" (20 ml, 50 ml, 100 ml),
                       tick "Used for variations", then set a price for each size under Variations.
                       The sizes show as buttons with their prices, and a size's own picture shows first.
  Other attributes ... any other attribute ticked "Visible on the product page" (e.g. Concentration)
                       is listed under "Details"
  Upsells ............ Linked Products → Upsells picks "You may also like" (else WooCommerce picks related ones)
  Reviews ............ WooCommerce → Settings → Products → Enable product reviews
  Featured (★) ....... star a product in Products → All products and it shows big at the start of the shop

And a "Home page scene" tab, for the Scenes hero at the top of the home page:
  Show in the hero .. Automatic, Yes or No. Automatic: when no perfume is set to Yes, the first six
                      perfumes show, in their menu order (Advanced tab → Menu order: 1, 2, 3 …).
  Scene style ....... Automatic picks it from the name and notes: marine notes → Deep sea, citrus →
                      Morning light, rose, oud, leather, amber → Dark plum. Or pick one, or "Navy and gold".
                      Morning light is a light scene, so its words turn navy.
  Bottle cut-out .... the bottle alone on a transparent background (PNG or WebP), straight on, about
                      700 × 1300 px. Empty: the cut-out that comes with the theme (Kenzar, Deniz and
                      Zest), else the product photo in a frame.
  Background photo .. optional, wide (about 2400 × 1350 px), empty middle, no text, under about 400 KB.
                      It replaces the drawn scene (smoke, petals, droplets and slices).
  Phone background .. optional, tall (about 1080 × 1920 px). Empty: phones use the wide photo.
  The scene shows the short name, the Subtitle (or a Concentration attribute), the one-line pitch (or
  the short description), the notes, the price and Add to cart from the product itself.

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
without them the footer lists the pages that exist, like Privacy policy).


== 4. Home page settings (Appearance → Customize → Encantees home page) ==

  Hero ............... Hero style: Scenes (default) or Magazine cover.
                       Scenes: one full-screen scene per perfume. Moving to the next perfume: the
                       bottle slides away into a burst of light, the next one rises in, its name builds
                       letter by letter, the notes follow and the petals or droplets drift in. Between
                       changes the bottle floats and everything drifts gently. Visitors change perfume
                       with the arrows, the names on the right, the lines at the bottom right, a swipe
                       or drag, or the arrow keys, and can stop it with the pause button.
                       "Move to the next perfume by itself" and "Seconds per perfume" (3 by default,
                       counted once the perfume has come in) set the timing. It stays still for
                       visitors who turn off motion on their device. Each perfume is set under
                       Products → Edit → Home page scene (section 2).
                       The big name is the product's Short name, or its name without "Eau de Parfum"
                       and the size ("Deniz Eau de Parfum" shows as "Deniz"). The line under it is
                       the One-line pitch, else the start of the short description.
                       Magazine cover: top line, big word (empty = site title), sale headline and
                       text, button, quiz link, duo offer, round badge, bottle image. These settings
                       only show when Magazine cover is picked.
                       "Inside" is filled in by itself from the "How it changes on your skin" product,
                       and "How it's made" from the How it's made steps.
  Gold strip ......... one message per line ({free_shipping} and {duo_off} fill themselves in)
  Products ........... how many bestsellers, which product tells the "scent story"
  Newsletter ......... Mailchimp/Brevo form URL, or leave empty and sign-ups are emailed to you
  Contact and social . email, phone, hours, Instagram, Facebook, YouTube, WhatsApp number
  Deal of the day .... which product (must be on sale; automatic = biggest discount), end date,
                       headline and text. No end date = the product's scheduled sale end, or midnight daily
  Duo and Why ........ the two duo perfumes (automatic = bestsellers), duo discount (%), duo offer text,
                       the four "Why Encantees" reasons (one per line: Title | Text), seal words
  Shop page .......... the shop's heading, text and top line, the featured perfume (on or off, and its
                       gold label) and "With every order" (it uses the four Why Encantees reasons).
                       Category and mood pages use their own name and description
                       (Products → Categories / Tags). The "Who it's for" buttons follow the order you
                       drag the categories into in Products → Categories. The mood list uses the tags
                       fresh, woody, floral, spicy and oud. How many perfumes show before "Show more":
                       Customize → WooCommerce → Product catalog → Products per row × Rows per page.
  Product page ....... the line under the price ("Inclusive of all taxes"), the three delivery, payment
                       and returns lines (Title | Text), the WhatsApp link text, "How to wear it",
                       "Shipping and returns", the notes heading and text, the "Made by Encantees" panel
                       (on or off, heading, text with {product}) and the "You may also like" heading.
  How it's made ...... heading, text, button and the steps, one per line:
                       Title | Short line | Text | Fact
                       The bottle fills step by step, the cap goes on when it is full and the last step
                       shows "On its way".
  Footer ............. tagline, giant word, payment methods line
  Show or hide ....... switch any home page section on or off

Live values in the texts: these words in curly brackets fill themselves in from the store.
  {max_off} ........ the biggest discount among perfumes on sale, e.g. 40
  {sale_end} ....... the date that sale ends (Products → Edit → Sale price → Schedule)
  {free_shipping} .. the minimum order for free shipping (WooCommerce → Settings → Shipping)
  {duo_off} ........ the duo discount (Duo and Why → Duo discount)
  If a value doesn't exist (no sale end date, no free-shipping rule, duo discount at 0), the
  sentence that uses it is left out by itself. With nothing on sale, the hero says "Our own
  perfumes, from Kozhikode." and its button says "Shop the collection".
  If you saved a text in the Customizer before version 1.8.3, your saved text stays: type the
  words in curly brackets into it, or click into the field, empty it and save to get the new
  wording back.

Deal of the day, the easy way: "Deal of the day" in the WordPress admin menu (between Comments and WooCommerce).
  One page to change the deal on the home page (handy for the shop owner):
    Show the deal ..... on or off
    Perfume ........... pick one, or Automatic (the biggest discount in the store)
    Deal price ........ becomes the perfume's sale price in WooCommerce (perfumes without sizes).
                        Empty = keep the price it has. Perfumes with sizes: set each size's sale price
                        in Products → Edit → Variations.
    Deal ends ......... every day at midnight, or a date and time (with a date picker). With a deal
                        price, WooCommerce can also end the sale price at the end of that day.
    Words ............. small label, headline, text, button and link
  The same settings are in Customize → Encantees home page → Deal of the day (with live preview).
  Appearance also has shortcuts to the hero, the home page settings, the shop page, the product page
  and contact details. On the home page the top bar has "Edit deal of the day".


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
    Encantees began in [YEAR] in Kozhikode. [Who started it, and what they could not find when they went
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


== 5a. Scent quiz ==

The same three questions (who it's for, the vibe, the budget) work in two places:
  * the home page section, and
  * the band between the rows on the shop, category and mood pages. There the quiz picks
    only from the perfumes in view: on Men, from the men's perfumes.
Matches use each perfume's category (Men, Women, Unisex, Gifts), mood tag (fresh, woody,
floral, spicy, oud) and price. Turn both off with Customize → Encantees home page →
Show or hide sections → Scent quiz.


== 5b. Cart, checkout and orders ==

Cart and Checkout always use the Encantees layout, whatever the Cart and Checkout pages hold
(WooCommerce's cart or checkout block, or the classic shortcode). Leave those pages as they are.

  Cart ........ quantities save by themselves, coupon field, order summary, "You may also like".
                The free-shipping bar only shows if you have a Free shipping method with a minimum
                order amount (WooCommerce → Settings → Shipping → your zone).
  Checkout .... no account or login: email, phone and address, then payment, on one page.
                Works with any payment plugin (Razorpay, PhonePe, Cashfree, PayU, COD...).
                Field order: Email | Phone, First | Last name, Country, Street address,
                Flat/landmark, PIN code | City, State.
                PIN code: once 6 digits are typed, the area shows under the field
                (e.g. "Kozhikode, Kerala · Areas: ...") and City (if empty) and State fill in.
                The place names come from India Post's PIN code directory (api.postalpincode.in),
                looked up by your server and remembered for 30 days. If that service is down,
                checkout still works: the line simply doesn't show.
  Thank you ... order number, total, payment, what they bought and where it goes.

Orders (admin menu, under Deal of the day):
  Each order with the customer, phone (tap to call or WhatsApp), address, items, any gift
  message and what to do about payment. "Mark completed" once it's sent: WooCommerce then
  emails the customer. Refunds, invoices and edits: "Open order" (WooCommerce's order screen).
  The red number on the menu = orders waiting to be packed.
  "Delete" moves an order to the Bin (a small box under the button asks first, and the message has an Undo). The Bin
  tab appears while it has orders: "Restore" brings one back as it was, "Delete permanently"
  removes it for good. Stock and order numbers aren't changed. Shop managers and admins only.

Order numbers (Orders page, right-hand box):
  Orders are numbered ENC-1001, ENC-1002… everywhere customers and you see them (emails,
  thank-you page, WooCommerce's order list, the Orders page, WhatsApp). Behind the
  scenes the order keeps its WordPress ID (the number in the order's web address).
  Change the prefix or the next number there. The next number can't go below a number an
  order already has. Going live: delete the test orders, then set "Next number" to 1001.
  Searching WooCommerce's orders for ENC-1003 or 1003 finds the order, and so does the
  "track your order" form.

Order emails (Orders page, right-hand box):
  Every new order is emailed to the address(es) there once it's paid, or placed with cash on
  delivery. Customers get a confirmation too. Tick "Customers must give a phone number" so
  couriers can always call (WooCommerce 11 makes the phone optional by default). "Send a test email" checks that your site can
  send mail; if the test never arrives, install an SMTP plugin.
  Email check (same box): says whether an SMTP plugin is active and which address emails are
  sent from, and lists the last emails the website sent ("Sent" or "Failed" with the error).
  "Failed" = the server refused to send. "Sent" but never arrived = the inbox blocked it.
  Either way the fix is an SMTP plugin connected to a real email account.
  On the first load of this version the theme switches on buying without an account, and
  gives WooCommerce's emails the Encantees colours if they still had WooCommerce's purple.
  Change either later on the Orders page or in WooCommerce → Settings.


== 5c. Moving the site (WAMP → prototype subdomain → real domain) ==

The theme has no fixed web addresses: every link, picture, font and email logo is built from
the site's current address, so the theme itself needs nothing when the site moves.
WordPress, though, saves the site address in its database (Settings → General, pictures in
product descriptions, menus). Move with a tool that replaces the old address everywhere,
including saved settings:
  * All-in-One WP Migration or Duplicator (export, then import on the new site), or
  * copy the files and database, then run Better Search Replace (or wp search-replace)
    from the old address to the new one.
Don't find-and-replace in the .sql file in a text editor: it breaks saved settings.
After moving: Settings → Permalinks → Save; send a test email from the Orders page.

Prototype for the client (company subdomain):
  * Settings → Reading → tick "Discourage search engines from indexing this site".
  * Upload robots.txt (sent separately) to the subdomain's root folder.
  * WooCommerce → Settings → Site visibility → Coming soon, and tick "Share your site with
    a private link". Send the client that link: they see the full site, everyone else
    (and Google) sees a "coming soon" page.
Going live on the real domain: delete that robots.txt, untick "Discourage search engines",
and set Site visibility to Live.


== 6. Files ==

  style.css ................ theme header
  functions.php ............ loads the files in /inc
  inc/setup.php ............ theme supports, menus
  inc/enqueue.php .......... CSS, JS, font preload
  inc/template-tags.php .... helpers (products, steps, buttons, defaults, scent quiz questions)
  inc/customizer.php ....... Customizer settings
  inc/admin-deal.php ....... the Deal of the day admin page and the Appearance shortcuts
  inc/admin-orders.php ..... the Orders admin page and the order email settings
  inc/order-numbers.php .... ENC-1001 style order numbers
  inc/cart-checkout.php .... cart, checkout and thank-you page layout, checkout fields, guest checkout
  inc/woocommerce.php ...... cart count, −% sale badge, shop cards, featured perfume, counts,
                             Buy now, "From ₹…" prices for sizes, You may also like
  inc/product-fields.php ... "Scent profile" product tab (notes, best worn, season, ingredients)
  inc/scenes.php ........... Scenes hero: which perfumes, scene styles, the drawn petals and light, and
                             the "Home page scene" product tab
  assets/js/admin-scene.js . the picture buttons on the Home page scene tab
  inc/newsletter.php ....... newsletter form handler (nonce, honeypot, rate limit)
  inc/contact.php .......... contact form handler: emails messages to you (nonce, honeypot, rate limit)
  front-page.php ........... the whole home page: all 12 sections and the product cards, in order,
                             in this one file (the theme has no template-parts folder)
  woocommerce.php .......... product pages, and the shop, category and mood pages (Encantees layout)
  page-about.php ........... About us page template
  page-contact.php ......... Contact us page template
  page.php ................. pages; Cart and Checkout get the Encantees layout
  header.php, footer.php, single.php, index.php, 404.php
  assets/css/main.css ...... all theme styles (colours are CSS variables at the top)
  assets/css/woocommerce.css shop, product, cart, checkout styles
  assets/js/main.js ........ menu, search, moods, rail, stages, quiz, countdown,
                             budget tabs, duo (adds both to cart), how it's made, contact form, toast,
                             shop "Show more", product pictures, size buttons, quantity, buy bar, reviews,
                             cart quantity buttons and the phone checkout bar
  assets/fonts/ ............ Manrope + Inter (SIL Open Font License)
  assets/js/scenes.js ...... the Scenes hero's motion (GSAP timelines, autoplay, swipe, keys)
  assets/js/vendor/ ........ GSAP and ScrollTrigger 3.15.1 (free GSAP Standard License, commercial use
                             included). Loaded only on the home page when the Scenes hero is on.
  assets/img/hero-bottle.webp  the Kenzar bottle the magazine cover shows when Hero → Bottle image is empty
  assets/img/scenes/ ....... bottle cut-outs for Kenzar, Deniz and Zest, used by the Scenes hero when
                             the product's Home page scene → Bottle cut-out is empty. The file name
                             is the perfume's short name in lower case (kenzar.webp).
  assets/img/logo-light.webp the cream (#F5F1E8) Encantess logo in the header (Customize → Site
                             Identity → Logo replaces it if you upload one there)
  assets/img/favicon.ico, favicon-192.png, favicon-512.png, apple-touch-icon.png
                             the gold "E" browser tab and phone home-screen icon (Customize → Site
                             Identity → Site Icon replaces it)
  assets/img/logo.webp ..... the gold logo, for anywhere you want it on a dark background
  assets/img/logo-email.png  the logo at the top of WooCommerce emails (WooCommerce → Settings →
                             Emails → Header image replaces it)
  assets/img/logo-shape.png  the logo's shape for the big wordmark at the bottom of the footer
                             (type a word in Customize → Footer → Giant word to show text instead)


== Offers: set them up in WooCommerce too ==

The theme shows your offers; WooCommerce applies them.
  Deal of the day .... put the product on sale (Products → Edit → Sale price). To end the deal on a
                       date, click "Schedule" next to the sale price; the countdown uses that date.
  Duo offer .......... applied by the theme: with 2 or more perfumes in the cart, "Duo offer (5% off)"
                       is taken off the order (after any coupon, before shipping). It shows in the cart,
                       at checkout, in the order and the emails. With one perfume the cart says "Add one
                       more perfume and get 5% off". Change the % in Customize → Encantees home page →
                       Duo and Why → Duo discount; 0 switches it off and hides every duo offer line.
  Shop by budget ..... tabs are Under ₹1,000, ₹1,000–₹1,999 and ₹2,000+. A tab with no products is hidden.


== Notes ==

* Fade-ins: below the first screen, sections and cards fade up as they scroll into view (not on the cart,
  checkout or account pages, and not for visitors who turn off motion on their device). To add or remove
  something, edit the list called selectors in initReveal() in assets/js/main.js.
* Newsletter, contact and order emails need your site to send mail. If test messages never arrive, install an SMTP plugin.
* Change colours in one place: the :root variables at the top of assets/css/main.css.
* Max width: --enc-max (1650px) in the same place.
