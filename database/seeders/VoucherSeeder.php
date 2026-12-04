<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    /**
     * Seed the base voucher types.
     */
    public function run(): void
    {
        $vouchers = [
            'Boleta',
            'Factura',
            'Nota de Venta',
        ];

        foreach ($vouchers as $type) {
            Voucher::updateOrCreate(
                ['type' => $type],
                ['status' => Status::Active],
            );
        }
    }
}
