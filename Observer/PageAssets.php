<?php
/**
 * SMCstylus_Slider – Body classes for the uses that are on; the stylesheets of what the library replaced stay out.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Page\Config as PageConfig;
use SMCstylus\Slider\ViewModel\Slider;

class PageAssets implements ObserverInterface
{
    /** Owl Carousel's stylesheets as themes and extensions add them in layout; an id that is not there is skipped. */
    private const OWL_CSS = [
        'owl.carousel/assets/owl.carousel.css',
        'Smartwave_Filterproducts::css/owl.carousel/assets/owl.carousel.css',
        'Bss_Gallery::js/owl.carousel.2.3.4/assets/owl.carousel.css',
    ];
    private const FOTORAMA_CSS = 'mage/gallery/gallery.css';

    public function __construct(
        private readonly Slider $slider,
        private readonly PageConfig $pageConfig
    ) {
    }

    public function execute(Observer $observer): void
    {
        foreach ($this->slider->bodyClasses() as $class) {
            $this->pageConfig->addBodyClass($class);
        }
        $assets = $this->pageConfig->getAssetCollection();
        if ($this->slider->isOn('gallery')) {
            $assets->remove(self::FOTORAMA_CSS);
        }
        if ($this->slider->replacesOwl()) {
            foreach (self::OWL_CSS as $id) {
                $assets->remove($id);
            }
        }
    }
}
