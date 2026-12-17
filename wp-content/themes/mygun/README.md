MyGun theme
===========

Every piece of front-end content is stored in the database and edited from
**wp-admin → MyGun Content**, in all three site languages (ქართული / English /
Русский). No template holds a literal string, image path, phone number, email
address or analytics ID.

Where things live
-----------------

| Admin screen | What it manages | Storage |
| --- | --- | --- |
| MyGun Content → *(tabs)* | Section headings, body copy, buttons, images, contact details, and the repeating lists: hero slides, service cards, gallery, training features and form dropdowns, footer links, social links | `mygun_options` |
| MyGun Content → Analytics & Scripts | Google Analytics ID, extra `<head>` / footer snippets | `mygun_options` |
| MyGun Content → UI Strings | Every fixed label, button and message on the site and in the browser JavaScript (~230 strings, grouped and searchable) | `mygun_strings` |
| MyGun Content → Filters & Countries | Shop filter headings, and the country list for "Country of manufacture" | `mygun_tax_labels`, `mygun_countries` |
| Products → *(each filter taxonomy)* | The individual filter options, each with its own ka / en / ru name | term meta `mygun_name_ka|en|ru` |
| Products → Categories | Category name and the icon used on the homepage cards | term meta `icon` |
| Settings → YouTube Videos | API key, allowed referer, channel list | `mygun_youtube_*` |

Using content in a template
---------------------------

```php
mygun_s( 'common.read_more' )                  // a UI string, current language
mygun_s( 'shop.of_total_results', array( '%total%' => 42 ) )
mygun_s_lang( 'messages.security_check_failed', $lang )   // AJAX, explicit language

mygun_opt( 'about_heading' )                   // a translated content field
mygun_opt_raw( 'contact_phone' )               // a plain field
mygun_opt_img( 'site_logo', 'full' )           // an image field

foreach ( mygun_opt_rows( 'hero_slides' ) as $row ) {     // a repeater
    mygun_row( $row, 'title' );
    mygun_row_img( $row, 'image', 'full' );
}
```

Adding a field or a string
--------------------------

* **Content field / repeater** — add it to `mygun_options_schema()` in
  `inc/mygun-theme-options.php`. It appears in the admin immediately.
* **UI string** — add it to `inc/mygun-strings-registry.php` and bump
  `MYGUN_STRINGS_SEED_VERSION` in `inc/mygun-strings.php` so the new key is
  backfilled into the database. JavaScript strings also need their key listed in
  `mygun_strings_js_keys()`; the front-end reads them from `mygun_auth.i18n`.

The registry file is a first-install seed and a safety net only — once a site has
run, the database is the source of truth and the admin screens are how the site
is edited.

---

Originally generated from `_s` / Underscores; the notes below are from that
starter theme.

[![Build Status](https://travis-ci.org/Automattic/_s.svg?branch=master)](https://travis-ci.org/Automattic/_s)

_s
===

Hi. I'm a starter theme called `_s`, or `underscores`, if you like. I'm a theme meant for hacking so don't use me as a Parent Theme. Instead try turning me into the next, most awesome, WordPress theme out there. That's what I'm here for.

My ultra-minimal CSS might make me look like theme tartare but that means less stuff to get in your way when you're designing your awesome theme. Here are some of the other more interesting things you'll find here:

* A modern workflow with a pre-made command-line interface to turn your project into a more pleasant experience.
* A just right amount of lean, well-commented, modern, HTML5 templates.
* A custom header implementation in `inc/custom-header.php`. Just add the code snippet found in the comments of `inc/custom-header.php` to your `header.php` template.
* Custom template tags in `inc/template-tags.php` that keep your templates clean and neat and prevent code duplication.
* Some small tweaks in `inc/template-functions.php` that can improve your theming experience.
* A script at `js/navigation.js` that makes your menu a toggled dropdown on small screens (like your phone), ready for CSS artistry. It's enqueued in `functions.php`.
* 2 sample layouts in `sass/layouts/` made using CSS Grid for a sidebar on either side of your content. Just uncomment the layout of your choice in `sass/style.scss`.
Note: `.no-sidebar` styles are automatically loaded.
* Smartly organized starter CSS in `style.css` that will help you to quickly get your design off the ground.
* Full support for `WooCommerce plugin` integration with hooks in `inc/woocommerce.php`, styling override woocommerce.css with product gallery features (zoom, swipe, lightbox) enabled.
* Licensed under GPLv2 or later. :) Use it to make something cool.

Installation
---------------

### Requirements

`_s` requires the following dependencies:

- [Node.js](https://nodejs.org/)
- [Composer](https://getcomposer.org/)

### Quick Start

Clone or download this repository, change its name to something else (like, say, `megatherium-is-awesome`), and then you'll need to do a six-step find and replace on the name in all the templates.

1. Search for `'_s'` (inside single quotations) to capture the text domain and replace with: `'megatherium-is-awesome'`.
2. Search for `_s_` to capture all the functions names and replace with: `megatherium_is_awesome_`.
3. Search for `Text Domain: _s` in `style.css` and replace with: `Text Domain: megatherium-is-awesome`.
4. Search for <code>&nbsp;_s</code> (with a space before it) to capture DocBlocks and replace with: <code>&nbsp;Megatherium_is_Awesome</code>.
5. Search for `_s-` to capture prefixed handles and replace with: `megatherium-is-awesome-`.
6. Search for `_S_` (in uppercase) to capture constants and replace with: `MEGATHERIUM_IS_AWESOME_`.

Then, update the stylesheet header in `style.css`, the links in `footer.php` with your own information and rename `_s.pot` from `languages` folder to use the theme's slug. Next, update or delete this readme.

### Setup

To start using all the tools that come with `_s`  you need to install the necessary Node.js and Composer dependencies :

```sh
$ composer install
$ npm install
```

### Available CLI commands

`_s` comes packed with CLI commands tailored for WordPress theme development :

- `composer lint:wpcs` : checks all PHP files against [PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).
- `composer lint:php` : checks all PHP files for syntax errors.
- `composer make-pot` : generates a .pot file in the `languages/` directory.
- `npm run compile:css` : compiles SASS files to css.
- `npm run compile:rtl` : generates an RTL stylesheet.
- `npm run watch` : watches all SASS files and recompiles them to css when they change.
- `npm run lint:scss` : checks all SASS files against [CSS Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/).
- `npm run lint:js` : checks all JavaScript files against [JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/).
- `npm run bundle` : generates a .zip archive for distribution, excluding development and system files.

Now you're ready to go! The next step is easy to say, but harder to do: make an awesome WordPress theme. :)

Good luck!
