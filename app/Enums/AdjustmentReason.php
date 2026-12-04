<?php

namespace App\Enums;

enum AdjustmentReason: string
{
    case InitialInventory = 'initial_inventory';
    case PhysicalCount = 'physical_count';
    case Decrease = 'decrease';
    case Breakage = 'break';
    case Other = 'other';
}
