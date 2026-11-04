<?php
/**
 * SMCstylus_Slider – Settings per store view and the library options of each use, for templates.
 *
 * A theme or module template gets this view model (layout argument `smc_slider`, or the object manager after a
 * ModuleManager check), asks isOn('<use>') and, when it is on, prints the markup with the options from here.
 * With the module absent or a switch off, the template keeps its own gallery / carousel.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\ViewModel;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Escaper;
use Magento\Framework\View\Asset\Repository as AssetRepository;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

class Slider implements ArgumentInterface
{
    public const PREFIX = 'smc_slider/';

    /** Uses with their own switch here. */
    public const SWITCHES = ['gallery', 'related', 'blog_product_posts', 'album', 'home_banner', 'home_products', 'home_inspiration', 'upsell'];

    /** Blog's own switch for its carousels (SMCstylus_Blog >= 3.52.0); read as a plain path, no class reference. */
    public const BLOG_LIBRARY = 'smcblog/display/carousel_library';

    /** The uses that replace an Owl Carousel; only with all of them on the Owl styles are dropped. */
    public const OWL_USES = ['related', 'blog_product_posts', 'blog_carousels', 'album', 'home_banner', 'home_products', 'home_inspiration', 'upsell'];

    private const THEMES = ['classic', 'aurora', 'vision', 'mono'];
    private const EASINGS = ['ios', 'smooth', 'snappy', 'spring', 'back', 'linear'];
    private const DOTS = ['dot', 'bar', 'line', 'capsule', 'none'];

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly Escaper $escaper,
        private readonly AssetRepository $assets
    ) {
    }

    public function isOn(string $use): bool
    {
        if ($use === 'blog_carousels') {
            return $this->value(self::BLOG_LIBRARY, true) === 'smcstylus_slider';
        }

        return in_array($use, self::SWITCHES, true) && $this->flag($use . '/enabled');
    }

    /** Anything on this store view: the head block then loads the styles. */
    public function isAnyOn(): bool
    {
        foreach ([...self::SWITCHES, 'blog_carousels'] as $use) {
            if ($this->isOn($use)) {
                return true;
            }
        }

        return false;
    }

    /** While this gallery is in use: the theme's discount badge over the large image. */
    public function showDiscountLabel(): bool
    {
        return $this->flag('gallery/discount_label');
    }

    /** While this gallery is in use: the theme's other badges (new, etc.) over the large image. */
    public function showOtherLabels(): bool
    {
        return $this->flag('gallery/other_labels');
    }

    /** CSS class of the chosen look, '' for the plain one. */
    public function themeClass(): string
    {
        $theme = (string)$this->value('general/theme');

        return in_array($theme, self::THEMES, true) ? 'ss-theme-' . $theme : '';
    }

    /**
     * Gallery options. $use: 'gallery' (product page) or 'album' (gallery album pages, with captions).
     * $ratio: 'w / h' of the stage, so the frame is reserved before the images load.
     */
    public function galleryOptions(string $use, string $ratio): array
    {
        $album = $use === 'album';
        $autoplay = $album ? 0 : $this->int('gallery/autoplay');

        return [
            // album pages: a separate thumbnail strip (stripOptions()) instead of the gallery's own thumbnails
            'nav' => $album ? 'none' : 'thumbs',
            'dotsPosition' => 'over',
            'thumbs' => 'bottom',
            'thumbsMobile' => 'bottom',
            'ratio' => preg_match('#^\d+(\.\d+)? / \d+(\.\d+)?$#', $ratio) ? $ratio : '1 / 1',
            'loop' => $this->flag($use . '/loop'),
            'autoplay' => $autoplay,
            'autoplayButton' => $autoplay > 0 && $this->flag('gallery/autoplay_button'),
            'videoAutoplay' => $this->flag($use . '/video_autoplay'),
            'videoSound' => $this->flag($use . '/video_sound'),
            'magnify' => 'auto',
            'magnifyTouch' => $this->flag($use . '/magnify_touch'),
            'fullscreen' => true,
            'zoom' => true,
            'caption' => $album,
            'labels' => [
                'fullscreen' => (string)__('Open fullscreen'),
                'close' => (string)__('Close'),
                'thumb' => (string)__('Image %1'),
                'video' => (string)__('Play video'),
                'slider' => ['region' => (string)($album ? __('Images') : __('Product images'))] + $this->sliderLabels(),
            ],
        ];
    }

    /** The thumbnail strip under an album: 6 thumbnails on a wide strip, 4 on a narrow one; a click picks the image. */
    public function stripOptions(): array
    {
        return [
            'perView' => 6,
            'gap' => 6,
            'arrows' => 'edge',
            'dots' => 'none',
            'keyboard' => false,
            'breakpoints' => [0 => ['perView' => 4], 560 => ['perView' => 6]],
            'labels' => ['region' => (string)__('Thumbnails')] + $this->sliderLabels(),
        ];
    }

    /**
     * Carousel options: 'related', 'blog_product_posts' or 'blog_carousels'. Every card keeps the configured width;
     * as many as fit are shown and the others scroll. Arrows and dots are the external controls that
     * carouselStart() prints in the title row.
     */
    public function carouselOptions(string $use): array
    {
        $autoplay = $use === 'blog_carousels' ? 0 : $this->int($use . '/autoplay');

        return [
            'autoWidth' => true,
            'gap' => $this->int($use . '/gap'),
            'peek' => 0,
            'loop' => $this->flag($use . '/loop'),
            'free' => $this->flag($use . '/free'),
            'arrows' => 'none',
            'dots' => in_array($d = (string)$this->value('general/dots'), self::DOTS, true) ? $d : 'dot',
            'dotsMax' => $this->int($use . '/dots_max'),
            'easing' => in_array($e = (string)$this->value($use . '/easing'), self::EASINGS, true) ? $e : 'ios',
            'autoplay' => $autoplay,
            'autoplayButton' => $autoplay > 0 && $this->flag($use . '/autoplay_button'),
            'videoAutoplay' => $this->flag('general/carousel_video_autoplay'),
            'videoSound' => $this->flag('general/carousel_video_sound'),
            'labels' => $this->sliderLabels(),
        ];
    }

    public function cardWidth(string $use): int
    {
        return max(100, min(600, $this->int($use . '/card_width')));
    }

    /** Home banner: one image at a time, dots over it, no arrows. $phone: without swipe unless the setting allows it. */
    public function heroOptions(bool $phone): array
    {
        return [
            'perView' => 1,
            'gap' => 0,
            'loop' => $this->flag('home_banner/loop'),
            'autoplay' => $this->int('home_banner/autoplay'),
            'videoAutoplay' => $this->flag('general/carousel_video_autoplay'),
            'videoSound' => $this->flag('general/carousel_video_sound'),
            'arrows' => 'none',
            'dots' => 'dot',
            'dotsPosition' => 'over',
            'autoHeight' => true,
            'drag' => !$phone || $this->flag('home_banner/touch_drag'),
            'labels' => ['region' => (string)__('Banners')] + $this->sliderLabels(),
        ];
    }

    /** Design ideas grid on phones: one card, the next one peeking in, no controls. */
    public function peekOptions(): array
    {
        return [
            'perView' => 1,
            'gap' => 20,
            'peek' => 50,
            'loop' => false,
            'arrows' => 'none',
            'dots' => 'none',
            'labels' => $this->sliderLabels(),
        ];
    }

    /**
     * Opening markup of a carousel: the wrapper that starts it, the title row (title on the left; dots, arrows
     * and the pause button on the right) and the slider root with its track. The cards already have their
     * final width before the script runs. $title '' prints the controls alone, on the right.
     */
    public function carouselStart(string $use, string $title, string $class = '', string $tag = 'h3'): string
    {
        $options = $this->carouselOptions($use);
        // In a script, not a data-mage-init attribute: inside a CMS page the content is parsed and printed again, and how
        // attributes with double quotes come back depends on the server's libxml (on one host they broke the attribute,
        // and with it every data-mage-init of the page).
        $id = 'smc-ss-' . bin2hex(random_bytes(4));
        $init = ['#' . $id => ['SMCstylus_Slider/js/carousel' => ['options' => $options]]];
        $tag = in_array($tag, ['h2', 'h3', 'h4', 'strong'], true) ? $tag : 'h3';
        $label = $this->escaper->escapeHtmlAttr($title !== '' ? $title : (string)__('Carousel'));
        $arrow = fn (string $k, string $d): string => '<button type="button" class="ss-arrow smc-ss-' . $k . '" aria-label="'
            . $this->escaper->escapeHtmlAttr((string)__($k === 'prev' ? 'Previous' : 'Next')) . '">'
            . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . $d . '"/></svg></button>';

        return '<script type="text/x-magento-init">' . json_encode($init, JSON_HEX_TAG | JSON_HEX_AMP) . '</script>'
            . '<div id="' . $id . '" class="smc-ss smc-ss--' . $use . ' ' . $this->escaper->escapeHtmlAttr(trim($this->themeClass() . ' ' . $class)) . '">'
            . '<div class="smc-ss-head">'
            . ($title !== '' ? '<' . $tag . ' class="smc-ss-title">' . $this->escaper->escapeHtml($title) . '</' . $tag . '>' : '')
            . '<div class="smc-ss-controls">'
            . ($options['dots'] !== 'none' ? '<div class="smc-ss-dots"></div>' : '')
            . $arrow('prev', 'M15 5l-7 7 7 7') . $arrow('next', 'M9 5l7 7-7 7')
            . '</div></div>'
            . '<div class="ss" style="--ss-gap:' . $options['gap'] . 'px;--smc-ss-card:' . $this->cardWidth($use) . 'px"'
            . ' aria-label="' . $label . '">'
            . '<div class="ss-viewport"><div class="ss-track">';
    }

    /**
     * A product / post card in the library's card markup (styled by the chosen look): the whole card is one link.
     * $img: a ready <img> tag; $sub: trusted inline HTML under the name (a price), '' for none;
     * $badge: trusted HTML over the image (the theme's discount label), '' for none.
     */
    public function card(string $url, string $img, string $name, string $sub = '', string $badge = ''): string
    {
        return '<a class="ss-card" href="' . $this->escaper->escapeUrl($url) . '" title="' . $this->escaper->escapeHtmlAttr($name) . '">'
            . '<div class="ss-card-img">' . $img . $badge . '</div>'
            . '<h3>' . $this->escaper->escapeHtml($name) . '</h3>'
            . ($sub !== '' ? '<p>' . $sub . '</p>' : '')
            . '</a>';
    }

    /** Related products: an add-to-cart button under each card. */
    public function showAddToCart(): bool
    {
        return $this->flag('related/add_to_cart');
    }

    public function carouselEnd(): string
    {
        return '</div></div></div></div>';
    }

    /** Body classes for theme styles that apply before the script runs: one per use that is on. */
    public function bodyClasses(): array
    {
        return array_map(
            static fn (string $use): string => 'smc-ss-on-' . $use,
            array_values(array_filter(self::SWITCHES, fn (string $use): bool => $this->isOn($use)))
        );
    }

    /** Every use of Owl Carousel the shop has is on the library: its stylesheets are not needed any more. */
    public function replacesOwl(): bool
    {
        foreach (self::OWL_USES as $use) {
            if (!$this->isOn($use)) {
                return false;
            }
        }

        return true;
    }

    /** Stylesheets of the library and of the shop integration, in load order. */
    public function cssUrls(): array
    {
        $files = ['css/slider.min.css', 'css/gallery.min.css', 'css/magento.css'];
        if ($this->themeClass() !== '') {
            array_splice($files, 2, 0, 'css/themes.min.css');
        }

        return array_map(fn ($f) => $this->assets->getUrl('SMCstylus_Slider::' . $f), $files);
    }

    private function sliderLabels(): array
    {
        return [
            'region' => (string)__('Carousel'),
            'prev' => (string)__('Previous'),
            'next' => (string)__('Next'),
            'slide' => (string)__('%1 of %2'),
            'goto' => (string)__('Go to slide %1'),
            'play' => (string)__('Play'),
            'pause' => (string)__('Pause'),
        ];
    }

    private function flag(string $path): bool
    {
        return $this->scopeConfig->isSetFlag(self::PREFIX . $path, ScopeInterface::SCOPE_STORE);
    }

    private function int(string $path): int
    {
        return max(0, (int)$this->value($path));
    }

    private function value(string $path, bool $absolute = false): mixed
    {
        return $this->scopeConfig->getValue($absolute ? $path : self::PREFIX . $path, ScopeInterface::SCOPE_STORE);
    }
}
