<?php

namespace Klevu\Search\Controller\Adminhtml\Sync;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Backend\Model\Session;
use Klevu\Search\Model\Product\Sync;
use Magento\Framework\Event\ManagerInterface;

class Clearlock extends \Magento\Backend\App\Action
{
    /**
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Klevu_Search::sync';

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeModelStoreManagerInterface;

    /**
     * @var \Magento\Backend\Model\Session
     */
    protected $_backendModelSession;

    /**
     * @var \Klevu\Search\Helper\Config
     */
    protected $_searchHelperConfig;

    /**
     * @var \Klevu\Search\Model\Sync
     */
    protected $_modelSync;

    /**
     * @var \Klevu\Search\Helper\Data
     */
    protected $_searchHelperData;

    /**
     * @var \Magento\Framework\Event\ManagerInterface
     */
    protected $_frameworkEventManagerInterface;

    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Klevu\Search\Model\Sync $modelSync
    ) {

        $this->_modelSync = $modelSync;
        $this->_frameworkEventManagerInterface = $context->getEventManager();

        parent::__construct($context);
    }

    /* clear the lock file */
    public function execute()
    {
        $filename = $this->getRequest()->getParam('filename');
        if (!$this->_modelSync->isValidKlevuLockFileName($filename)) {
            $this->messageManager->addErrorMessage(__('Invalid lock file name.'));
            $this->_redirect($this->_redirect->getRefererUrl());

            return;
        }
        $message = $this->_modelSync->clearKlevuLockFile($filename);
        $this->messageManager->addSuccessMessage(__($message));
        $this->_redirect($this->_redirect->getRefererUrl());
    }
}
