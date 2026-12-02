<?php
/**
 * Copyright © Voltz Projects. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace VoltzProjects\Popup\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Popup extends AbstractDb
{
    /**
     * Initialize the resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('voltzprojects_popup', 'entity_id');
    }
}
