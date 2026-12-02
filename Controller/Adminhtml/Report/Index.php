<?php
/**
 * Copyright © Voltz Projects. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace VoltzProjects\Popup\Controller\Adminhtml\Report;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    const ADMIN_RESOURCE = 'VoltzProjects_Popup::report';

    public function __construct(
        Action\Context $context,
        protected PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('VoltzProjects_Popup::report');
        $resultPage->getConfig()->getTitle()->prepend(__('Popup Report'));
        return $resultPage;
    }
}
