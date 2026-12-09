<?php
/**
 * SMCstylus_Slider – Motion curves of the library.
 *
 * @author    Mihai-Călin SIMION <smcstylus@gmail.com> | https://www.smcstylus.com
 * @copyright Copyright (c) 2026 Mihai-Călin SIMION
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
