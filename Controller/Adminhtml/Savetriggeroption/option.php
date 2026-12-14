<?php

namespace Klevu\Search\Controller\Adminhtml\Savetriggeroption;

use Klevu\Search\Helper\Config as Klevu_HelperConfig;
use Magento\Backend\App\Action\Context as ActionContext;

class option extends \Magento\Backend\App\Action
{
    /**
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = Klevu_HelperConfig::ADMIN_RESOURCE_CONFIG;

    /**
     * @var \Klevu\Search\Helper\Config
     */
    protected $_searchHelperConfig;

    /**
     * Construct
     *
     * @param ActionContext $context
     * @param Klevu_HelperConfig $searchHelperConfig
     */
    public function __construct(
        ActionContext $context,
        Klevu_HelperConfig $searchHelperConfig)
    {
        $this->_searchHelperConfig = $searchHelperConfig;
        parent::__construct($context);
    }

    public function execute() {
        $trigger_options = $this->getRequest()->getParam("trigger_options");
        // Source model is Magento\Config\Model\Config\Source\Yesno
        if (!is_scalar($trigger_options) || !in_array((string)$trigger_options, ['0', '1'], true)) {
            return;
        }
        $this->_searchHelperConfig->saveTriggerOptions((string)$trigger_options);
    }
}
