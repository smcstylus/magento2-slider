<?php
/**
 * SMCstylus_Slider – Dot styles of the library for the carousels.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Dots implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'dot', 'label' => __('Round dots')],
            ['value' => 'bar', 'label' => __('Bar (the active dot stretches)')],
            ['value' => 'line', 'label' => __('Lines')],
            ['value' => 'capsule', 'label' => __('Capsule')],
            ['value' => 'none', 'label' => __('None')],
        ];
    }
}
