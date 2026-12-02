<?php
/**
 * Copyright © Voltz Projects. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace VoltzProjects\Popup\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    const ADMIN_RESOURCE = 'VoltzProjects_Popup::popup';

    public function __construct(
        Context $context,
        protected PageFactory $pageFactory
    ) {
        parent::__construct($context);
    }

    /**
     * Updates grid
     *
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        $resultPage = $this->pageFactory->create();
        $resultPage->setActiveMenu('VoltzProjects_Popup::popup');
        $resultPage->getConfig()->getTitle()->prepend(__('Popup Settings'));
        return $resultPage;
    }

    /**
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('VoltzProjects_Popup::popup');
    }
}
