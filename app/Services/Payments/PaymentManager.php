<?php

namespace App\Services\Payments;

use InvalidArgumentException;

class PaymentManager
{
   protected $mapping;


    public function __construct()
    {
        $this->mapping = config('payments.gateways', []);
    }


    public function gateway(string $name): PaymentGatewayInterface
    {
        $name = strtolower($name);


        if (!isset($this->mapping[$name])) {
        throw new InvalidArgumentException("Gateway {$name} not supported.");
        }


        $class = $this->mapping[$name];


        return app($class);
    }


    public function default(): PaymentGatewayInterface
    {
        return $this->gateway(config('payments.default'));
    }
}
