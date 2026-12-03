<?php

namespace Klevu\Search\Controller\Adminhtml\Savesyncoption;

use Klevu\Search\Helper\Config as ConfigHelper;
use Klevu\Search\Model\System\Config\Source\Syncoptions;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;

class Option extends Action
{
    /**
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = ConfigHelper::ADMIN_RESOURCE_CONFIG;

    /**
     * @var ConfigHelper
     */
    protected $_searchHelperConfig;

    /**
     * @param Context $context
     * @param ConfigHelper $searchHelperConfig
     */
    public function __construct(Context $context, ConfigHelper $searchHelperConfig)
    {
        $this->_searchHelperConfig = $searchHelperConfig;
        parent::__construct($context);
    }

    /**
     * @return ResponseInterface|ResultInterface|void
     */
    public function execute()
    {
        $sync_options = $this->getRequest()->getParam("sync_options");
        $allowedOptions = [
            (string)Syncoptions::SYNC_PARTIALLY,
            (string)Syncoptions::SYNC_ALL,
        ];
        if (!is_scalar($sync_options) || !in_array((string)$sync_options, $allowedOptions, true)) {
            return;
        }
        $this->_searchHelperConfig->saveSyncOptions((string)$sync_options);
    }
}
