/**
 * SMCstylus_Slider – starts a carousel printed by ViewModel\Slider::carouselStart()/carouselEnd():
 * the Slider on the .ss root, its arrows and dots in the controls row under it, the pause button joins them.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
define(['smcSlider'], function (lib) {
    'use strict';

    return function (config, wrap) {
        var root = wrap.querySelector('.ss'),
            row = wrap.querySelector('.smc-ss-controls'),
            options = Object.assign({}, config.options),
            slider;

        if (!root || root.ssSlider) {
            return;
        }
        if (row) {
            options.controls = {
                prev: row.querySelector('.smc-ss-prev'),
                next: row.querySelector('.smc-ss-next'),
                dots: row.querySelector('.smc-ss-dots')
            };
        }
        slider = new lib.Slider(root, options);

        // the library puts the pause button in its own bar under the slides; one row of controls is enough
        function joinPlay() {
            var play = root.querySelector(':scope > .ss-bar > .ss-play');

            if (play && row) {
                // after a rebuild (update()) the old button is stale: the library made a new one
                Array.prototype.forEach.call(row.querySelectorAll('.ss-play'), function (old) {
                    old.remove();
                });
                row.appendChild(play);
            }
        }

        joinPlay();
        slider.on('ready', joinPlay);
    };
});
