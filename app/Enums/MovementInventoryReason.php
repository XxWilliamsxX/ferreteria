<?php

namespace App\Enums;

enum MovementInventoryReason: string
{
    case Buy = 'buy';
    case Sale = 'sale';
    case ReturnCustomer = 'return_customer';
    case ReturnSupplier = 'return_supplier';
    case Annulment = 'annulment';
    case Adjustment = 'adjustment';
    case Other = 'other';
}
