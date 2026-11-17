<?php
/**
 * SMCstylus_Slider – Help block.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_Slider';
    }

    public function getIconClass(): string
    {
        return 'ri-slideshow-3-line';
    }

    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'smc_slider']);
    }

    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcslider/about/index');
    }

    public function getDocSections(): array
    {
        return [
            [
                'id' => 'overview',
                'title' => (string)__('1. What it does'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The module brings the SMCstylus Slider library (carousel and product gallery, no dependencies) to the shop: the product gallery, the gallery album pages, the related and up-sell products, the home page carousels and the blog carousels can run on it.')],
                    ['type' => 'p', 'text' => (string)__('Every use has its own switch, per store view, and all are off after installation. With a switch off, the theme\'s or the blog\'s own gallery or carousel stays exactly as it was. The styles are loaded only on store views where a use is on.')],
                    ['type' => 'note', 'text' => (string)__('The product gallery, the album pages and the related products need a theme whose templates ask this module; SMCstylus Blog 3.52.0 or later does it for its carousels.')],
                ],
            ],
            [
                'id' => 'general',
                'title' => (string)__('2. General'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Setting'), (string)__('What it does')], 'rows' => [
                        [(string)__('Look'), (string)__('The library\'s theme: colours and shape of the cards, arrows, dots and buttons. Default: Classic.')],
                        [(string)__('Dots of the Carousels'), (string)__('The style of the dots next to the arrows of every carousel. Default: Round dots.')],
                    ]],
                ],
            ],
            [
                'id' => 'gallery',
                'title' => (string)__('3. Product gallery'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The large image with the thumbnails under it: magnifier on hover, fullscreen with zoom on click, swipe on phones. The first image is printed by the server and the frame is reserved, so nothing jumps; the other images load when they are near. Choosing a colour or size swaps the images as with the theme\'s gallery.')],
                    ['type' => 'table', 'head' => [(string)__('Setting'), (string)__('What it does')], 'rows' => [
                        [(string)__('Use SMCstylus Slider'), (string)__('Default: No.')],
                        [(string)__('Autoplay (ms)'), (string)__('Time between two images; 0 = no autoplay. Default: 3000. It pauses on hover, on keyboard focus, in a hidden tab and off screen.')],
                        [(string)__('Pause / Play Button'), (string)__('Over the bottom of the image. Default: Yes.')],
                        [(string)__('Loop'), (string)__('After the last image comes the first. Default: Yes.')],
                        [(string)__('Magnifier on Phones'), (string)__('A long press shows a round lens above the finger. Default: Yes.')],
                        [(string)__('Start the video when its slide is reached'), (string)__('It starts muted and stays muted until the visitor unmutes it in the player. Default: No.')],
                        [(string)__('With sound'), (string)__('Shown when the setting above is Yes. Tries with sound; browsers usually refuse that until the visitor has used the page, then it starts muted. Default: No.')],
                        [(string)__('Discount Label'), (string)__('The theme\'s discount badge over the large image. Default: Yes.')],
                        [(string)__('Other Labels (New, etc.)'), (string)__('The theme\'s other badges over the large image. Default: No.')],
                    ]],
                ],
            ],
            [
                'id' => 'album',
                'title' => (string)__('4. Gallery album pages'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('With SMCstylus Gallery or BSS Gallery, each album page shows the large image with its title and description under it and a strip of thumbnails below (6 on a wide strip, 4 on a narrow one, centred when there are fewer). A click opens fullscreen with zoom. Slider detects the gallery module automatically.')],
                    ['type' => 'p', 'text' => (string)__('YouTube and Vimeo videos and .mp4 / .webm files play in the gallery; any other video stays a link under the image.')],
                    ['type' => 'p', 'text' => (string)__('While a video plays, autoplay waits; it goes on 3 seconds after the video is paused or ends.')],
                    ['type' => 'table', 'head' => [(string)__('Setting'), (string)__('What it does')], 'rows' => [
                        [(string)__('Start the video when its slide is reached'), (string)__('It starts muted and stays muted until the visitor unmutes it in the player. Default: No.')],
                        [(string)__('With sound'), (string)__('Shown when the setting above is Yes. Tries with sound; browsers usually refuse that until the visitor has used the page, then it starts muted. Default: No.')],
                    ]],
                ],
            ],
            [
                'id' => 'carousels',
                'title' => (string)__('5. Carousels'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Related products, the blog\'s articles about a product and the blog\'s carousels share one look: the title on the left, the dots and the arrows on its right, and cards of one size: same width, same image area, the name on two lines, the price on one. As many cards as fit the width are shown; the others scroll. A discounted product shows the old price crossed out and the theme\'s discount badge on the image. A link keeps its colour on mouse over and once visited; only the name is underlined.')],
                    ['type' => 'table', 'head' => [(string)__('Setting'), (string)__('What it does')], 'rows' => [
                        [(string)__('Use SMCstylus Slider'), (string)__('Related products and articles about a product. The blog\'s other carousels follow the Carousel Library setting of SMCstylus Blog.')],
                        [(string)__('Card Width (px)'), (string)__('Every card keeps this width. Defaults: related products 272, articles about a product 212, blog carousels 215.')],
                        [(string)__('Space between Cards (px)'), (string)__('Default: 15.')],
                        [(string)__('Autoplay (ms)'), (string)__('Time between two moves; 0 = no autoplay. Defaults: related products 4000, articles about a product 0. The blog\'s other carousels have none.')],
                        [(string)__('Pause / Play Button'), (string)__('Next to the arrows, when there is autoplay.')],
                        [(string)__('Carousels: Start the video when its slide is reached'), (string)__('It starts muted and stays muted until the visitor unmutes it in the player. Default: No.')],
                        [(string)__('Carousels: With sound'), (string)__('Shown when the setting above is Yes. Tries with sound; browsers usually refuse that until the visitor has used the page, then it starts muted. Default: No.')],
                        [(string)__('Loop'), (string)__('After the last card comes the first. Default: Yes.')],
                        [(string)__('Free Scrolling'), (string)__('A swipe keeps gliding with momentum and stops anywhere, instead of snapping to a card. Default: Yes.')],
                        [(string)__('Most Dots Shown'), (string)__('With more cards, the dots become a moving window whose edge dots shrink. 0 = all. Default: 5.')],
                        [(string)__('Motion'), (string)__('The curve of the movement. Default: iOS (soft stop).')],
                        [(string)__('Add-to-Cart Button'), (string)__('Related products: under each card. Default: No, the whole card opens the product.')],
                    ]],
                ],
            ],
            [
                'id' => 'home',
                'title' => (string)__('6. Home page and up-sell box'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Each has its own switch. With all the Owl Carousel uses on and the gallery on, the page no longer requests Owl Carousel or Fotorama files.')],
                    ['type' => 'table', 'head' => [(string)__('Setting'), (string)__('What it does')], 'rows' => [
                        [(string)__('Home Banner'), (string)__('One image at a time, dots over it, the first image without waiting for a script. Default: a new image every 3000 ms, in a loop, no swipe on phones. It pauses on hover, on keyboard focus, in a hidden tab and off screen.')],
                        [(string)__('Home: Product Carousels'), (string)__('The theme\'s own product cards stay; the title row, dots and arrows are this module\'s. Card width 265 px, 20 px between cards, no autoplay.')],
                        [(string)__('Home: Design Ideas Grid'), (string)__('A slider on phones, one card with the next one peeking in; a plain grid on larger screens.')],
                        [(string)__('Up-sell Products'), (string)__('The cards of the related products, square pictures, no title. Card width 155 px, no autoplay.')],
                    ]],
                ],
            ],
            [
                'id' => 'theme',
                'title' => (string)__('7. For theme developers'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('A template gets this module\'s view model (layout argument smc_slider), asks isOn() for its use and null-checks it, so it keeps working without the module. The library is available to RequireJS as smcSlider, with Slider and Gallery in it. The colours can be fine-tuned with the library\'s custom properties, for example:')],
                    ['type' => 'code', 'text' => '.smc-ss[class], .smc-ssg[class] { --ss-accent: #222; --ss-on-accent: #fff; }'],
                ],
            ],
        ];
    }
}
