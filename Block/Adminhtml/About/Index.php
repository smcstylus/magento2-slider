<?php
/**
 * SMCstylus_Slider – About block.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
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

    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcslider/help/index');
    }
}
