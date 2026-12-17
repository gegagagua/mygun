# mygun.ge: design audit (Phase 1)

Audited 2026-11-02 against the live site https://mygun.ge. No code was changed.

**Method**
- Playwright (Chromium) at 1440px and 390px wide, logged out. Pages: home (KA, EN, RU), shop, product, cart, news and contact.
- Read the theme templates and the stylesheets `assets/style.css`, `assets/css/custom.css` and `assets/css/mygun-modern.css`.
- Measured rendered fonts through Chrome DevTools, colour contrast (WCAG formula), tap-target sizes and horizontal overflow.

Screenshots are in
`/tmp/claude-1000/-var-www-digitalfix-projects-mygun/73aeba2e-d263-43f2-af60-6dd4040c0b1d/scratchpad/shots/`.

**Coverage gaps**
- **Product page, cart and checkout are hidden from visitors.** WooCommerce "Coming soon" is on for store pages (see P0-1), so visitors get a "Great things are on the horizon" page instead.
- The product page was audited from server-rendered HTML instead.
- The cart was not audited: logged out it only shows the coming-soon page.
- Checkout could not be audited. With an empty cart it redirects to the cart.

---

## 1. Problems ranked by impact

### P0: broken or blocking (fix first)

**P0-1. The store is in "coming soon" mode.**
- Settings: `woocommerce_coming_soon = yes`, `store_pages_only = yes`.
- The shop grid is public, but every "view product" link, the cart and checkout show a WooCommerce coming-soon page with a serif font that is not part of the theme.
- Members who add products can't share them.
- This is a setting, not design: WooCommerce → Settings → Site visibility. It's listed first because it outweighs every visual issue below.

**P0-2. Georgian headings render in a random device font.**
- `"Audiowide", cursive` is declared 72 times, on headings, prices, card titles and the hero.
- Audiowide has no Georgian letters, so the browser picks a system fallback. It was DejaVu Sans on the test machine. Windows (Sylfaen) and macOS/iOS will each show something different.
- Result: headings like "ჩვენი პროდუქტები" and "MC5 კარაბინი" mix two fonts in one line, and their look depends on the visitor's device.
- This is the main reason the site reads as amateur in Georgian.

**P0-3. Mobile shop is unusable.**
- On 390px, the categories plus 14 filter dropdowns come first. The first product starts about **2,000px down**, around the third screen.
- The page is also **402px wide on a 390px screen**: `.row.mygun-shop-grid` overflows by 12px, so the page scrolls sideways.

**P0-4. Contact page title is cut off on mobile.** "დაგვიკავშირდით" is set too large and runs off-screen. In the contact form, the field icons sit on top of the first letter of each placeholder. The phone icon in the info list is missing (empty box).

**P0-5. Placeholder imagery undermines trust.**
- Every product card shows the same rifle photo.
- The hero and category tiles use stock model photos unrelated to the products.
- No design work can fix this. The system below assumes real product photos: ideally a cut-out or neutral background, square, at least 1200px.

### P1: high impact on how premium the site feels

**P1-1. Two competing golds plus leftover Bootstrap colours.**
- The old template's olive-gold `#878244` (247 uses) sits next to the newer `#c8a24a` (in `mygun-modern.css`). Both appear on the same screen: olive section flags and prices, gold buttons.
- Bootstrap blues, greens and reds also leak in.
- White on `#878244` is **3.96:1, which fails AA**.
- There are 60+ unique hex values in `assets/style.css` alone, and the 208 custom properties in `mygun-modern.css` don't cover the older files.

**P1-2. Too many typefaces.**
- Five families load: Audiowide, Poppins, Oswald, Manrope and Noto Sans Georgian. A system fallback adds a sixth.
- They come from two Google Fonts requests, and one of them is an `@import` inside CSS that blocks rendering.
- Product titles have three different styles depending on the page:
  - Home: Poppins, olive, bold.
  - Shop: Audiowide, white.
  - Related products: Oswald, white.

**P1-3. "Gamer" styling cues.**
- Skewed parallelogram buttons.
- Slanted olive flags beside every section heading.
- Tilted 3D category cards.
- Glow shadows.
- These are what make the site read as a game UI rather than Daniel Defense or Vortex.
- On desktop the tilted category tiles also **clip their own labels** ("პისტოლეტები" and "გლუვლულიანი თოფები" are cut off at the bottom).

**P1-4. Product cards say very little.**
- Each card is an image, title, price and a full-width "პროდუქტის ნახვა" button. The button takes about a quarter of the card and repeats 9 times per page.
- No caliber, action, condition or location, even though that data exists in the spec taxonomies.
- Titles wrap unevenly, so prices don't line up across a row.
- Only the button is the link, not the whole card.

**P1-5. Product page has no next step.**
- The title, price and spec table are solid.
- But there's no primary action: no call or contact-seller button (the phone is often empty), no seller info and no location near the price.
- When a product has no photo, the page shows nothing where the image should be.
- For a marketplace, "contact the seller" is the conversion.

**P1-6. Hero carousel.**
- Centred text sits over a face.
- The three thumbnail tabs underneath repeat the slides' text.
- Arrows are pinned to the screen edges.
- On desktop there's no button at all, while mobile shows "ყიდვა / დაწვრილებით".

**P1-7. No trust signals.**
- No phone number in the header.
- No address or legal entity in the footer.
- No mention of licensing or permit requirements for firearm sales.
- No delivery or returns info.
- No seller verification badge.
- Premium firearms retailers put these up front because buyers look for them.

### P2: consistency and polish

**Accessibility**
- No `:focus-visible` styles anywhere, and `outline: none` appears 23 times.
- On mobile, 26 of 60 tap targets on home are under 44px; card title links are 15px tall.
- On the shop, 43 of 74 tap targets are under 44px; category links are 27px tall.

**Contrast**
- Muted text `#6f7580` on the page background is 3.9–4.1:1. That fails for small text.
- `#666` on `#111` (profile and add-product screens) is 3.29:1.

**Section headings** come in two styles: left-aligned with a rule, and centred with a flag.

**Shop desktop**
- About 120px of empty space above the content.
- 14 filter dropdowns, all open.
- "Uncategorized (0)" is listed.

**News**
- The page is empty ("სიახლეები ვერ მოიძებნა") while its filter chip says "UNCATEGORIZED 1".
- That chip is all caps, in Oswald.

**Newsletter band**
- The envelope icon overlaps the heading.
- The band is olive and skewed.

**Footer**
- A wide empty middle column.
- A second "shop" call to action.
- Small, low-contrast legal links.

**Header**
- 108px tall with a ~60px logo.
- No cart or search, which is fine for a marketplace, but there's no search anywhere on the site.

**Performance (Lighthouse risk)**
- Two copies of jQuery (WP 3.7.1 and the theme's 3.6.0).
- Three carousel libraries (Owl, bxSlider, Slick) plus Isotope, Masonry, jQuery UI, Magnific, MeanMenu, Modernizr and Tether.
- `allplugins.css` `@import`s 9 files in a render-blocking chain, including Bootstrap (155 KB) and animate.css (74 KB).
- Phase 2 can drop some of these, but that touches JS. I'd treat it as a separate, tested step.

---

## 2. Proposed design system

**Direction: "machined brass".**
- The reference brands share a few traits: anodised black, cerakote earth tones, engraved markings and precise data.
- So the system is quiet: low radius, hairline borders, real specs.
- It spends its boldness in one place: **the spec strip**. That is caliber, action and condition, set like receiver engraving, on every card and on the product page.
- No skews, glows, tilts or flags.

### Colour tokens

| Token | Hex | Use |
|---|---|---|
| `--c-ink` | `#121417` | page background (anodised black, slightly cool) |
| `--c-steel` | `#1B1F24` | cards, header, raised surfaces |
| `--c-steel-2` | `#252A31` | inputs, hover surface, image well |
| `--c-line` | `#343A42` | hairline borders, dividers |
| `--c-text` | `#ECEAE6` | primary text (warm off-white) |
| `--c-text-2` | `#A9AEB6` | secondary text, **7.4:1** on ink |
| `--c-brass` | `#C9A35B` | the single accent: primary buttons, price, focus ring; **8.0:1** on ink |
| `--c-brass-press` | `#B08A45` | hover/pressed |
| `--c-fde` | `#8F8063` | Flat Dark Earth: tags, spec chips, icons (decorative only, never body text) |
| `--c-ok` / `--c-warn` / `--c-err` | `#6FAF7A` / `#D9A441` / `#D9645A` | form and status states |

- Retire `#878244` and all Bootstrap colours.
- Text on brass buttons is `--c-ink` (8:1).

### Typography

**Recommendation: one superfamily for all three languages**
- Noto Sans plus Noto Sans Georgian, both variable on Google Fonts with weight and width axes.
- One design covers Latin, Cyrillic and Mkhedruli, so KA, EN and RU pages look like the same brand.
- That replaces 5 families with 2 files from the same family.

| Role | Face | Setting |
|---|---|---|
| Display / headings | Noto Sans (Georgian) **condensed** (`wdth` 75), weight 600–700 | technical, compact; condensing also absorbs longer Georgian strings |
| Body / UI | Noto Sans (Georgian), normal width, 400/500/600 | |
| Prices, specs, counts | same face, `font-variant-numeric: tabular-nums` | prices line up; no separate mono or display font |

**Alternative:** FiraGO.
- It has more character, with Georgian, Latin and Cyrillic in one family.
- But it isn't on Google Fonts, so it would be self-hosted (OFL licence).

To verify in Phase 2: that the `wdth` axis subset loads for Georgian on Google Fonts.

**Rules**
- **Sizes:** type scale ratio 1.25, base 16px: 12 · 14 · 16 · 20 · 25 · 31 · 39 · 49. Use `clamp()` for h1 and h2 so mobile drops two steps.
- **Line height:** 1.6 for body text, 1.15–1.25 for headings. Georgian has tall ascenders, so headings keep at least 1.15.
- **Case:** no all-caps. Georgian has no case, so caps make EN and RU look different from KA.
- **Line length:** at most 70 characters for body text.

### Spacing, radius, elevation

- **Spacing** (4px base): `4 8 12 16 24 32 48 64 96`.
  - Section padding: 96 desktop, 64 mobile.
  - Card padding: 16–24.
  - Grid gap: 24, or 16 on mobile.
- **Radius:**
  - `--r-sm: 2px` for chips and inputs.
  - `--r-md: 4px` for buttons and cards.
  - `--r-lg: 8px` only for modals.
  - Replaces the current 16px "glass" radius: machined edges, not bubbles.
- **Elevation:**
  - Surfaces are separated by tone and a 1px `--c-line` border, not shadow.
  - One shadow, for menus and modals only: `0 12px 32px rgb(0 0 0 / .45)`.
  - No glow.

### Buttons

| Variant | Look |
|---|---|
| Primary | brass fill, ink text, weight 600, 48px tall, 4px radius, no skew |
| Secondary | transparent, 1px `--c-line` border, `--c-text` text; hover turns the border brass |
| Text link | brass, underline on hover |

- **All buttons:**
  - Minimum 44×44px.
  - Labels may wrap in Georgian, so no fixed widths.
  - Focus: 2px brass outline with 2px offset.

### Product card

```
┌───────────────────────────┐
│                           │  image well (--c-steel-2), 1:1,
│        [ product ]        │  object-fit: contain, real cut-out photo
│                           │
├───────────────────────────┤
│ SIG Sauer P226            │  title, 2 lines max, 16/600
│ [9x19] [DA/SA] [ახალი]     │  spec strip: FDE chips, 12px, tabular
│                           │
│ 3 690 ₾          თბილისი  │  price brass 20/700 tabular · location text-2
└───────────────────────────┘
```

- The whole card is one link, and the "view" button is removed.
- Hover: border turns brass and the image scales 1.02. That's the only card motion.
- Fixed title height, so prices line up across a row.

### Product page (layout concept)

```
┌──────────────── 7 col ───────────────┐ ┌────── 5 col ──────┐
│  main image (contain, steel-2 well)  │ │ SIG Sauer P226    │ h1 condensed
│                                      │ │ 3 690 ₾           │ brass, tabular
│  [thumb][thumb][thumb][thumb]        │ │ [9x19][DA/SA][new]│ spec strip
└──────────────────────────────────────┘ │ ☎ Call seller     │ primary
                                         │ Seller · location │ trust block
                                         └───────────────────┘
  Description (≤70ch)            │ Specifications (2-col table, zebra by tone)
```

### Shop on mobile

- Filters move into a "ფილტრები (n)" button that opens a full-height sheet.
- Categories become a horizontal chip row.
- The first product appears within the first screen.

### Alignment

- Content is left-aligned everywhere: headings, cards and forms.
- Centring is kept only for the hero headline and empty states.

---

## 3. Phase 2 plan (after approval)

The order follows your brief:

1. **Tokens and fonts.**
   - Put the tokens in one place (`assets/css/mygun-tokens.css`, loaded first).
   - Point old selectors at the tokens.
   - Replace the Audiowide, Poppins, Oswald and Manrope declarations, and drop the CSS `@import` font request.
2. **Header and navigation.** Includes focus states, 44px targets and a phone link.
3. **Hero.** Includes a desktop button and fixes the text sitting over the face.
4. **Category tiles.** Flat, no tilt, labels not clipped.
5. **Product cards and grid.** Includes the spec strip, mobile filter sheet and overflow fix.
6. **Product page.** Includes the contact button and an image fallback.
7. **Cart and checkout.** Styling only; no WooCommerce hooks or logic.
8. **Footer.** Includes trust and legal info, contrast fixes and the news/newsletter clean-up.

**Each step:**
- Screenshot before and after at 1440 and 390, in KA, EN and RU.
- Check contrast and tap targets.
- Commit theme files only.

**Constraints**
- Only the mygun theme is touched: no core and no plugins.
- No WooCommerce hook, price or checkout changes.
- No new JS libraries.

### Decisions needed before Phase 2

1. **Coming-soon mode.** Turn it off? Without that, the product page, cart and checkout redesign can't be checked by visitors, and I can only screenshot them through server-side renders.
2. **No staging.** `/var/www/digitalfix/projects/mygun` is the live docroot, so every edit is public immediately. Options:
   - (a) Work live, section by section. Each change is small and reversible.
   - (b) Set up a staging copy first. Recommended for the token and font step, which changes every page at once.
3. **Git.**
   - The working tree has many uncommitted changes, including WordPress core files and earlier theme work (the member product edit/hide/delete feature).
   - Per-section commits will stage only the files I touch.
   - Should the existing theme changes be committed first, as a baseline?
4. **Fonts.** Noto Sans plus Noto Sans Georgian (Google Fonts, recommended), or self-hosted FiraGO?
5. **Unused JS and CSS libraries.** Include a separate clean-up step (duplicate jQuery, extra sliders, animate.css)? It's the biggest performance win, but it's riskier, so I'd only do it with your OK.
