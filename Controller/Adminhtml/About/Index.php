<?php
/**
 * SMCstylus_Slider – About page controller.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-slider
 */
declare(strict_types=1);

namespace SMCstylus\Slider\Controller\Adminhtml\About;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'SMCstylus_Slider::about';

    public function __construct(Context $context, private readonly PageFactory $pageFactory)
    {
        parent::__construct($context);
    }

    public function execute()
    {
        $page = $this->pageFactory->create();
        $page->setActiveMenu('SMCstylus_Slider::about');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Slider - About'));
        return $page;
    }
}
