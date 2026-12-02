<?php
/**
 * Copyright © Voltz Projects. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace VoltzProjects\Popup\Block\Adminhtml\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use VoltzProjects\Popup\Ui\Component\Listing\Column\Actions;
use VoltzProjects\Popup\Block\Adminhtml\Edit\GenericButton;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * @inheritdoc
     *
     * @return array
     */
    public function getButtonData()
    {
        $data = [];
        if ($this->getPopupId()) {
            $data = [
                'label' => __('Delete'),
                'on_click' => '',
                'data_attribute' => [
                    'mage-init' => [
                        'Magento_Ui/js/form/button-adapter' => [
                            'actions' => [
                                [
                                    'targetName' => 'voltzprojects_popup_form.voltzprojects_popup_form',
                                    'actionName' => 'deletePopup',
                                    'params' => [
                                        $this->getDeleteUrl(),
                                    ]
                                ]
                            ],
                        ],
                    ],
                ],
                'sort_order' => 20
            ];
        }
        return $data;
    }

    /**
     * Get delete button url.
     *
     * @return string
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function getDeleteUrl(): string
    {
        $entityId = $this->getEntityId();
        return $this->getUrl(Actions::POPUP_PATH_DELETE, ['entity_id' => $entityId]);
    }
}
