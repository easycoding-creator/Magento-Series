<?php 
namespace EasyCoding\FirstModule\Api; 

/**
 * @param float $amount
 * @return string
 */
interface PaymentInterface {
    public function pay(float $amount): string ; 
}