<?php

namespace App\Enums;

enum MovementCasingReason: string
{
    case Sale = 'sale';
    case Purchase = 'purchase';
    case Expense = 'expense';
    case Withdrawal = 'withdrawal';
    case Adjustment = 'adjustment';
    case Other = 'other';
}
