<?php
/**
 * Copyright © Voltz Projects. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace VoltzProjects\Popup\Model\ResourceModel\Popup;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use VoltzProjects\Popup\Model\Popup as Model;
use VoltzProjects\Popup\Model\ResourceModel\Popup as ResourceModel;

class Collection extends AbstractCollection
{
    /**
     * Initialize the collection model and resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
