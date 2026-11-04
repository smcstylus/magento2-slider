<?php
/**
 * SMCstylus_Slider – Motion curves of the library.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Easing implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'ios', 'label' => __('iOS (soft stop)')],
            ['value' => 'smooth', 'label' => __('Smooth')],
            ['value' => 'snappy', 'label' => __('Snappy')],
            ['value' => 'spring', 'label' => __('Spring')],
            ['value' => 'back', 'label' => __('Back')],
            ['value' => 'linear', 'label' => __('Linear')],
        ];
    }
}
