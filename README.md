<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Slider

**A carousel and product gallery for the Magento 2 storefront: product gallery, album pages, related and up-sell products, home page and blog carousels, every use behind its own switch.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15%20tested-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.4-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Features](#features) · [Configuration](#configuration)

<br>

<a href="media/readme/home.png"><img src="media/readme/home.png" alt="A home page: a full-width banner with five dots over it and, under it, a Recommended Products carousel with its title on the left, dots and arrows on the right, and product cards with a picture, a name and a price (demo data)" width="900"></a>

<sub>Home page banner and product carousel, with the title row of the module (demo data).</sub>

</div>

---

## What it does

| | |
| --- | --- |
| 🖼️ **Product gallery** | Large image, thumbnails, magnifier, fullscreen with zoom, autoplay with a pause button, videos, the discount label. Keeps the API that configurable products and swatches call. |
| 📚 **Album pages** | Albums from SMCstylus Gallery or BSS Gallery: large image with its title and description, thumbnail strip, fullscreen with zoom. |
| 🛍️ **Product carousels** | Related and up-sell products, cards of one size, as many as fit the width, old price and discount label on discounted products. |
| 🏠 **Home page** | Banner with the first image shown before any script, product carousels, a design ideas grid that becomes a slider on phones. |
| 📰 **Blog carousels** | Recent, popular and related posts, the products of a post and the articles about a product, with SMCstylus Blog. |
| 🎚️ **One switch per use** | Per store view, all off after installation. With a switch off, the theme's or the blog's own gallery or carousel stays as it was. |

The module carries the [SMCstylus Slider](https://github.com/smcstylus/smcstylus-slider) library 1.2.1 (no
dependencies) and its styles load only on store views where a use is on. With every Owl Carousel use and the
gallery on, the page no longer requests Owl Carousel or Fotorama files.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 or later (tested up to 2.4.6-p15)
- PHP 8.1 – 8.4 (tested on 8.1)
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.14.0 or later
- A theme whose templates ask this module: the module adds settings, the library and the markup helpers, and the
  theme's templates decide to use them (see [For theme developers](#for-theme-developers)). Without that, a switch
  changes nothing on the page.
- Optional: [SMCstylus Blog](https://github.com/smcstylus/magento2-blog-on-steroids) 3.52.0 or later for the blog carousels
  (its templates already ask this module), SMCstylus Webp for WebP copies of the gallery images

## Install

```bash
composer require smcstylus/module-slider
bin/magento module:enable SMCstylus_Slider
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento setup:static-content:deploy   # production mode
bin/magento cache:flush
```

**First run:** every use is off after installation. Turn on the ones your theme supports in **Stores →
Configuration → SMCstylus → Slider**, for the whole shop or one store view. For the blog carousels, set **Carousel
Library** to SMCstylus Slider in the settings of SMCstylus Blog.

**Update:** `composer update smcstylus/module-slider`, then `bin/magento setup:upgrade`,
`setup:di:compile` and `setup:static-content:deploy` (production mode) and `cache:flush`.

## Features

### Product gallery

**Thumbnails, autoplay button and discount label**

<a href="media/readme/gallery.png"><img src="media/readme/gallery.png" alt="A product gallery: a large image with a red -20% corner triangle, a fullscreen button at the top right, a pause button over the bottom of the image and five thumbnails under it, the first one framed (demo data)" width="719"></a>

<sub>The large image, the pause button over it, the theme's discount triangle and the thumbnails (demo data).</sub>

- A magnifier on hover, a long press shows a round lens on phones, a click opens fullscreen with zoom, a swipe
  changes the image.
- The first image is printed by the server and the frame is reserved, so nothing jumps; the other images load when
  they are near.
- Autoplay pauses on hover, on keyboard focus, in a hidden tab and off screen.
- Choosing a colour or size swaps the images as with the theme's gallery: the module keeps the gallery API on
  `$(root).data('gallery')` and the `gallery:loaded` event.
- The theme's discount label stays over the image (setting, on by default); its other labels are off by default.

### Videos

YouTube and Vimeo videos and `.mp4` / `.webm` files play in the gallery; any other video stays a link under the
image. While a video plays, autoplay waits, and goes on 3 seconds after the video is paused or ends. A setting can
start a video when its slide is reached: muted until the visitor unmutes it in the player, and never for visitors
who asked for reduced motion.

### Album pages

**Caption and thumbnail strip**

<a href="media/readme/album.png"><img src="media/readme/album.png" alt="An album page: the album title and description, a large image with a fullscreen button, the image's title and description under it, and a centred strip of five thumbnails with the first one framed (demo data)" width="900"></a>

<sub>An album from a compatible gallery module: the image's caption once, under the image, and the strip under it (demo data).</sub>

The strip shows 6 thumbnails on a wide screen and 4 on a narrow one, centred when there are fewer. The list of
albums stays as it is.

### Carousels

**Title row, dots, arrows and cards in the Classic look**

<a href="media/readme/related.png"><img src="media/readme/related.png" alt="A Related Products carousel: the title on the left; dots, previous and next arrows and a pause button on the right; five cards of one size with a picture, a name on up to two lines and a price, two of them with a discount triangle, the old price crossed out and the new price in red (demo data)" width="900"></a>

<sub>Related products: as many cards as fit, old and new price, the discount triangle on the picture (demo data).</sub>

Every card has the same width, the same image area, the name on two lines and the price on one. A link keeps its
colour on mouse over and once visited; only the name is underlined. With more cards than **Most Dots Shown**, the
dots become a moving window whose edge dots shrink. Related products can show an add-to-cart button under each card;
without it, the whole card opens the product.

The home page product carousels keep the theme's own cards, as in the first picture; only the title row, the dots
and the arrows are this module's.

### For theme developers

A template gets the view model `SMCstylus\Slider\ViewModel\Slider` (layout argument `smc_slider`), asks `isOn()` for
its use and null-checks it, so it keeps working without the module. The module already passes the argument to the
blocks `product.info.media.image`, `product.info.media.labels`, `catalog.product.related`, `product.info.upsell`,
`pattern.related` and `gallery.category`.

```php
<?php $slider = $block->getData('smc_slider'); ?>
<?php if ($slider && $slider->isOn('related')): ?>
    <?= /* @noEscape */ $slider->carouselStart('related', (string)__('Related Products')) ?>
    <?php foreach ($items as $item): ?>
        <?= /* @noEscape */ $slider->card($url, $imgTag, $name, $priceHtml, $badgeHtml) ?>
    <?php endforeach; ?>
    <?= /* @noEscape */ $slider->carouselEnd() ?>
<?php else: ?>
    <!-- the template's own carousel -->
<?php endif; ?>
```

The uses are `gallery`, `album`, `related`, `upsell`, `blog_product_posts`, `blog_carousels`, `home_banner`,
`home_products` and `home_inspiration`. `galleryOptions()`, `carouselOptions()`, `heroOptions()`, `peekOptions()` and
`stripOptions()` return the library options of a use. The library is available to RequireJS as `smcSlider`, with
`Slider` and `Gallery` in it. Body classes `smc-ss-on-<use>` let a theme style what comes before the script.

Colours are the library's custom properties:

```css
.smc-ss[class], .smc-ssg[class] { --ss-accent: #222; --ss-on-accent: #fff; }
```

## Configuration

**Stores → Configuration → SMCstylus → Slider** (every setting per store view)

<a href="media/readme/settings.png"><img src="media/readme/settings.png" alt="The Slider settings: the General group with Look, Dots of the Carousels and the video setting, the Product Gallery group with Use SMCstylus Slider, Autoplay, Pause / Play Button, Loop, Magnifier on Phones, Discount Label, Other Labels and the video setting, and the other uses as collapsed groups" width="900"></a>

<sub>General and Product Gallery open, the other uses collapsed; here the gallery is switched on (the default is No).</sub>

| Group | Settings (default) |
| --- | --- |
| General | Look (Classic; also Plain, Aurora, Vision, Mono), Dots of the Carousels (Round dots; also Bar, Lines, Capsule, None), Carousels: Start the video when its slide is reached (No), Carousels: With sound (No) |
| Product Gallery | Use SMCstylus Slider (No), Autoplay (3000 ms), Pause / Play Button (Yes), Loop (Yes), Magnifier on Phones (Yes), Discount Label (Yes), Other Labels (No), Start the video when its slide is reached (No), With sound (No) |
| Gallery Album Pages | Use SMCstylus Slider (No), Loop (Yes), Magnifier on Phones (Yes), Start the video when its slide is reached (No), With sound (No) |
| Related Products | Use SMCstylus Slider (No), Card Width (272 px), Space between Cards (15 px), Autoplay (4000 ms), Pause / Play Button (Yes), Loop (Yes), Free Scrolling (Yes), Most Dots Shown (5), Motion (iOS), Add-to-Cart Button (No) |
| Blog: Articles about This Product | Use SMCstylus Slider (No), Card Width (212 px), Space between Cards (15 px), Autoplay (0 = none), Pause / Play Button (No), Loop (Yes), Free Scrolling (Yes), Most Dots Shown (5), Motion (iOS) |
| Blog Carousels | Card Width (215 px), Space between Cards (15 px), Loop (Yes), Free Scrolling (Yes), Most Dots Shown (5), Motion (iOS); turned on by SMCstylus Blog's **Carousel Library** setting |
| Home Banner | Use SMCstylus Slider (No), Autoplay (3000 ms), Loop (Yes), Swipe on Phones (No) |
| Home: Product Carousels | Use SMCstylus Slider (No), Card Width (265 px), Space between Cards (20 px), Autoplay (0 = none), Pause / Play Button (No), Loop (Yes), Free Scrolling (Yes), Most Dots Shown (5), Motion (iOS) |
| Home: Design Ideas Grid | Use SMCstylus Slider (No): a slider at 767 px and narrower, a plain grid above |
| Up-sell Products | Use SMCstylus Slider (No), Card Width (155 px), Space between Cards (15 px), Autoplay (0 = none), Pause / Play Button (No), Loop (Yes), Free Scrolling (Yes), Most Dots Shown (5), Motion (iOS) |

**Motion** is the curve of the movement: iOS (soft stop), Smooth, Snappy, Spring, Back or Linear. **Free Scrolling**
lets a swipe glide with momentum and stop anywhere, instead of snapping to a card.

**Help**

<a href="media/readme/help.png"><img src="media/readme/help.png" alt="The Help page in the admin: a table of contents on the left and on the right what the module does, every setting per use with its default, and a section for theme developers" width="900"></a>

<sub>The full guide is in the admin: SMCstylus Tools → Slider → Help.</sub>

## Uninstall

Set SMCstylus Blog's **Carousel Library** back first if you use it, then:

```bash
bin/magento module:disable SMCstylus_Slider
composer remove smcstylus/module-slider
bin/magento setup:upgrade
```

The theme's and the blog's own galleries and carousels come back, for templates that null-check the view model.
Left behind: the settings under `smc_slider/*`. The module has no tables and stores no files. Drop the settings by
hand if you do not reinstall.

## Where things are

- **SMCstylus Tools → Slider** — Configuration, Help, About
- **Stores → Configuration → SMCstylus → Slider**
- View model: `SMCstylus\Slider\ViewModel\Slider`, layout argument `smc_slider`
- RequireJS: `smcSlider` (the library), `SMCstylus_Slider/js/carousel`, `SMCstylus_Slider/js/gallery`

## Links

- Repository: <https://github.com/smcstylus/magento2-slider>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-slider/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-slider>

## License

MIT. See [LICENSE](LICENSE), and [NOTICE](NOTICE) for the parts that come from others.

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
