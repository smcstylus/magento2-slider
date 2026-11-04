/**
 * SMCstylus_Slider – the library's Gallery on a server-rendered root.
 *
 * The root holds the first image as a real <picture>/<img> (the <img> marked data-smc-first): it becomes the first visible
 * slide as it is, so the image the browser already painted (LCP) is never replaced. Items are Magento's
 * Fotorama-shaped gallery data {thumb, img, full, caption, isMain, type, videoUrl} with optional *_webp twins,
 * srcset/srcset_webp/sizes on the main one, and on album pages a description and a link.
 *
 * With config.api the root also gets the part of the mage/gallery API that configurable.js and
 * swatch-renderer.js call on [data-gallery-role=gallery-placeholder]: first, last, prev, next, seek,
 * updateData, returnCurrentImages, updateOptions; then 'gallery:loaded' is triggered.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
define(['jquery', 'smcSlider'], function ($, lib) {
    'use strict';

    /** A playable video URL in the form the library knows, or null (then the item stays an image). */
    function videoUrl(item) {
        var url = item.type === 'video' && item.videoUrl || '',
            m = /(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/))([\w-]{11})/.exec(url);

        if (m) {
            return 'https://www.youtube.com/watch?v=' + m[1];
        }
        m = /vimeo\.com\/(?:video\/|channels\/[^\/]+\/|groups\/[^\/]+\/videos\/)?(\d+)/.exec(url);
        if (m) {
            return 'https://vimeo.com/' + m[1];
        }

        return /^https?:\/\/[^?#]+\.(mp4|webm)(\?|#|$)/i.test(url) ? url : null;
    }

    function mainIndex(data) {
        var i;

        for (i = 0; i < data.length; i++) {
            if (data[i] && data[i].isMain) {
                return i;
            }
        }

        return 0;
    }

    return function (config, element) {
        var $root = $(element),
            data = config.data || [],
            size = config.size || [],
            first = element.querySelector('img[data-smc-first]'),
            gallery;

        function toItem(item, i, node) {
            var webp = item.srcset_webp || item.img_webp,
                video = videoUrl(item);

            return {
                node: node || null,
                src: item.img,
                srcset: item.srcset || '',
                sizes: item.srcset ? item.sizes : '',
                sources: webp ? [{type: 'image/webp', srcset: webp, sizes: item.srcset_webp ? item.sizes : ''}] : [],
                width: size[0],
                height: size[1],
                alt: item.caption || '',
                caption: item.caption || '',
                full: item.full_webp || item.full || item.img,
                thumb: item.thumb_webp || item.thumb || item.img,
                video: video,
                // album pages: a video the gallery cannot play stays a link
                link: item.type === 'video' && !video && item.videoUrl ? item.videoUrl : null,
                description: item.description || ''
            };
        }

        function items(list, start, node) {
            return list.map(function (item, i) {
                return toItem(item, i, i === start ? node : null);
            });
        }

        /** Album captions: the title, then the description and a video link when there are any. */
        function caption(i) {
            var cap = element.querySelector('.ssg-caption'),
                item = gallery.items[i],
                el;

            if (!cap || !item) {
                return;
            }
            cap.textContent = '';
            el = document.createElement('strong');
            el.textContent = item.caption;
            cap.appendChild(el);
            if (item.description) {
                el = document.createElement('span');
                el.textContent = item.description;
                cap.appendChild(el);
            }
            if (item.link) {
                el = document.createElement('a');
                el.href = item.link;
                el.target = '_blank';
                el.rel = 'noopener';
                el.textContent = config.options.labels.video;
                cap.appendChild(el);
            }
            cap.hidden = !(item.caption || item.description || item.link);
        }

        if (!data.length || element.ssGallery) {
            return;
        }
        first = first && (first.closest('picture') || first);
        gallery = new lib.Gallery(element, $.extend(true, {}, config.options, {
            items: items(data, config.index || 0, first),
            start: config.index || 0
        }));
        element.classList.add('smc-ssg--ready');
        // album pages: the thumbnail strip printed right after the root picks and follows the stage
        if (config.strip && element.nextElementSibling && element.nextElementSibling.classList.contains('smc-ss-strip')) {
            new lib.Slider(element.nextElementSibling, $.extend(true, {}, config.strip, {navFor: gallery.stageEl}));
        }
        if (config.options.caption) {
            gallery.on('change', caption);
            caption(gallery.current);
        }

        if (!config.api) {
            return;
        }
        $root.data('gallery', {
            first: function () {
                gallery.goTo(0);
            },
            last: function () {
                gallery.goTo(data.length - 1);
            },
            prev: function () {
                gallery.prev();
            },
            next: function () {
                gallery.next();
            },

            /** 1-based like mage/gallery; negative counts from the end. */
            seek: function (i) {
                if (typeof i === 'number' && i !== 0) {
                    gallery.goTo(i > 0 ? i - 1 : data.length + i);
                }
            },
            updateData: function (images) {
                var start;

                if (Array.isArray(images) && images.length) {
                    data = images;
                    start = mainIndex(images);
                    gallery.setItems(items(images, start, null), start);
                }
            },
            returnCurrentImages: function () {
                return $.extend(true, [], data);
            },
            updateOptions: $.noop
        }).trigger('gallery:loaded');
    };
});
