<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Seed the base payment methods.
     */
    public function run(): void
    {
        $paymentMethods = [
            'Efectivo',
            'Yape',
            'Tarjeta de Crédito',
            'Tarjeta de Débito',
        ];

        foreach ($paymentMethods as $name) {
            PaymentMethod::updateOrCreate(
                ['name' => $name],
                ['status' => Status::Active],
            );
        }
    }
}
