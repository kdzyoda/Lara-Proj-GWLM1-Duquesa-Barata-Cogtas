<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationsSeeder extends Seeder
{
    /**
     * Run the database seeds for shifts, transactions, transaction items, and audit logs.
     */
    public function run(): void
    {
        $mainBranch = Organization::where('code', 'BR-MAIN')->firstOrFail();
        $supplier = Organization::where('code', 'SUP-BCR')->firstOrFail();

        $manager = User::where('email', 'manager@paddlerscoffee.test')->firstOrFail();
        $cashier = User::where('email', 'cashier@paddlerscoffee.test')->firstOrFail();
        $admin = User::where('email', 'admin@paddlerscoffee.test')->firstOrFail();

        $closedShift = Shift::updateOrCreate(
            ['shift_number' => 'SHF-20261224-001'],
            [
                'branch_id' => $mainBranch->id,
                'user_id' => $cashier->id,
                'reviewed_by' => $manager->id,
                'status' => 'closed',
            ]
        );

        $openShift = Shift::updateOrCreate(
            ['shift_number' => 'SHF-20261224-002'],
            [
                'branch_id' => $mainBranch->id,
                'user_id' => $manager->id,
                'reviewed_by' => null,
                'status' => 'open',
            ]
        );

        $spanishLatte = Product::where('sku', 'PCH-ESP-001')->firstOrFail();
        $croissant = Product::where('sku', 'PCH-PAS-005')->firstOrFail();

        $saleTransaction = Transaction::updateOrCreate(
            ['transaction_number' => 'TXN-20261224-0001'],
            [
                'shift_id' => $closedShift->id,
                'supplier_id' => null,
                'posted_by' => $cashier->id,
                'voided_by' => null,
                'transaction_type' => 'sale',
                'status' => 'posted',
            ]
        );

        TransactionItem::updateOrCreate(
            [
                'transaction_id' => $saleTransaction->id,
                'product_id' => $spanishLatte->id,
            ],
            [
                'quantity' => 2.00,
                'unit_price' => $spanishLatte->selling_price,
            ]
        );

        TransactionItem::updateOrCreate(
            [
                'transaction_id' => $saleTransaction->id,
                'product_id' => $croissant->id,
            ],
            [
                'quantity' => 1.00,
                'unit_price' => $croissant->selling_price,
            ]
        );

        $restockTransaction = Transaction::updateOrCreate(
            ['transaction_number' => 'TXN-20261224-0002'],
            [
                'shift_id' => $openShift->id,
                'supplier_id' => $supplier->id,
                'posted_by' => $manager->id,
                'voided_by' => null,
                'transaction_type' => 'restock',
                'status' => 'posted',
            ]
        );

        TransactionItem::updateOrCreate(
            [
                'transaction_id' => $restockTransaction->id,
                'product_id' => $spanishLatte->id,
            ],
            [
                'quantity' => 25.00,
                'unit_price' => 75.00,
            ]
        );

        AuditLog::firstOrCreate([
            'user_id' => $admin->id,
            'branch_id' => $mainBranch->id,
            'action' => 'seed_initial_data',
            'entity_type' => 'Organization',
        ]);

        AuditLog::firstOrCreate([
            'user_id' => $manager->id,
            'branch_id' => $mainBranch->id,
            'action' => 'review_shift',
            'entity_type' => 'Shift',
        ]);
    }
}
