<?php 
namespace EasyCoding\FirstModule\Controller\Di;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use EasyCoding\FirstModule\Model\OrderProcess;
use Magento\Framework\Controller\Result\RawFactory;

class Index extends Action{

    private $orderProcess;
    private $rawFactory;

    public function __construct(
        Context $context,
        OrderProcess $orderProcess,
        RawFactory $rawFactory
    ){
        $this->orderProcess = $orderProcess;
        $this->rawFactory = $rawFactory;
        parent::__construct($context);
    }

    public function execute(){
        $payment = $this->orderProcess->process(500);
        $result = $this->rawFactory->create();
        $result->setContents("Payment testing <br>". $payment. "<br>". $this->orderProcess->getClassName());
        return $result;
    }

}