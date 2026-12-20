<?php 
namespace EasyCoding\FirstModule\Model;
use EasyCoding\FirstModule\Api\PaymentInterface;

class OrderProcess {
    private $payment;
    public function __construct(PaymentInterface $payment){
        $this->payment = $payment;
    }

    public function process(float $amount){
        return $this->payment->pay($amount);
    }

    public function getClassName(){
        return get_class($this->payment);
    }
}