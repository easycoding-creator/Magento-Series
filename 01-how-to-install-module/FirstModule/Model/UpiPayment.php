<?php 
namespace EasyCoding\FirstModule\Model;
use EasyCoding\FirstModule\Api\PaymentInterface;

class UpiPayment implements PaymentInterface{
    
    public function pay(float $amount):string{
        return "Upi Payment ".$amount;
    }
}