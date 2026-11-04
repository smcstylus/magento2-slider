/**
 * SMCstylus_Slider – starts the Slider on markup a CMS block already holds (children become the slides, nothing is
 * re-created, so an image already painted stays). minWidth / maxWidth: only on such a window; a leftover class of
 * another carousel library in config.removeClass goes.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
define(['smcSlider'], function (lib) {
    'use strict';

    return function (config, element) {
        var width = window.innerWidth;

        if (element.ssSlider || config.minWidth && width < config.minWidth || config.maxWidth && width > config.maxWidth) {
            return;
        }
        if (config.removeClass) {
            element.classList.remove(config.removeClass);
        }
        if (config.addClass) {
            element.className += ' ' + config.addClass;
        }
        new lib.Slider(element, config.options);
    };
});
