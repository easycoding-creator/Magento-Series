<?php 
namespace EasyCoding\FirstModule\Model;
use EasyCoding\FirstModule\Api\PaymentInterface;

class CashPayment implements PaymentInterface{
    
    public function pay(float $amount):string{
        return "Cash Payment ".$amount;
    }
}