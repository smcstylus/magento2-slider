# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.4] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.0.3] - 2026-11-17

### Changed
- Gallery album settings and help are provider-neutral and work automatically with SMCstylus Gallery while retaining
  the existing BSS Gallery layout compatibility.

## [1.0.2] - 2026-11-05

### Changed

- The product gallery's pause / play button sits under the large image, on the right, instead of over the picture or a video's own controls.
- The SMCstylus Slider library 1.2.1.

### Fixed

- The gallery's pause / play button no longer also opens fullscreen.
- Arrows, dots and buttons of galleries and carousels stay under the theme's open phone menu.

## [1.0.1] - 2026-11-04

### Fixed

- Carousels inside a CMS page or widget could stop every script of the page that starts from `data-mage-init`. A CMS page is parsed and printed again, and on some servers the JSON of the carousel's attribute came back with its double quotes unescaped. The carousel now starts from a `text/x-magento-init` script on its own id, which no server rewrites.

## [1.0.0] - 2026-11-04

First public release, under the MIT licence. Needs SMCstylus Main Core 1.14.0 or later.

### Added
- The SMCstylus Slider library 1.2.0 (UMD bundle and CSS from its `dist/`) as the RequireJS module `smcSlider`.
- Product gallery on the library: thumbnails, magnifier, fullscreen with zoom, autoplay with a pause button, first
  image printed by the server, reserved frame, WebP twins, videos (a playing video holds autoplay, which resumes 3 seconds
  after it stops; settings "Start the video when its slide is reached" and "With sound", separately for the product
  gallery, the album gallery and the carousels), and the gallery API used by configurable
  products and swatches. The theme's discount label on (setting), its other labels (new, etc.) off (setting).
- Gallery album pages (Bss Gallery): large image with a caption (title, description), thumbnail strip with `navFor`,
  fullscreen with zoom; a strip with fewer thumbnails than fit is centred.
- Carousels for related products, the blog's articles about a product and the blog's carousels: title row with dots
  and arrows, cards of one size (width setting, fixed image area, name on two lines, price on one), as many as fit,
  library card markup, old price and the shop's discount label on discounted products, the link keeps its colour on hover and
  once visited (only the name is underlined), optional add-to-cart button.
- Home page: banner (autoplay 3000 ms, loop, first image painted before the script), product carousels (the theme's cards, the module's title row and controls), design ideas grid on phones; up-sell box. Each behind its own switch.
- With every Owl use and the gallery on, the Owl Carousel and Fotorama stylesheets stay out of the page (`Observer\PageAssets`), and body classes `smc-ss-on-<use>` let a theme style what comes before the script.
- Settings per store view, every use off by default; dot style and look as settings; Help and About pages;
  translations in English, Romanian, French, German and Italian.
