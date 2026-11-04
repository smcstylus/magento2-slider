<?php
/**
 * SMCstylus_Slider – Look of the controls: the library's themes.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Theme implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '', 'label' => __('Plain')],
            ['value' => 'classic', 'label' => __('Classic')],
            ['value' => 'aurora', 'label' => __('Aurora')],
            ['value' => 'vision', 'label' => __('Vision')],
            ['value' => 'mono', 'label' => __('Mono')],
        ];
    }
}
