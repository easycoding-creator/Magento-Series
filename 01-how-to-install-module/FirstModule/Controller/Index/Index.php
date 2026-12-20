<?php 

namespace EasyCoding\FirstModule\Controller\Index;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use EasyCoding\FirstModule\Model\OrderProcess;


class Index extends Action {

    private $orderProcessor;
    protected $pageFactory;

    public function __construct(
        Context $context,
        PageFactory $pageFactory,
        OrderProcess $orderProcessor
    ){
        $this->pageFactory = $pageFactory;
        $this->orderProcessor = $orderProcessor;
        parent::__construct($context);
    }

    public function execute(){
        // echo $this->orderProcessor->process(500);
        return $this->pageFactory->create();
    }
}

?>