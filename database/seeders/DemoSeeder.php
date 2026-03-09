<?php

namespace Database\Seeders;

use App\Models\CashRegister;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Admin globale
        $admin = User::firstOrCreate(
            ['email' => 'admin@smpos.local'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'active'   => true,
            ]
        );
        $admin->assignRole('admin');

        // Shop owner demo
        $owner = User::firstOrCreate(
            ['email' => 'owner@smpos.local'],
            [
                'name'     => 'Mario Rossi',
                'password' => Hash::make('password'),
                'active'   => true,
            ]
        );
        $owner->assignRole('shop_owner');

        // Operator demo
        $operator = User::firstOrCreate(
            ['email' => 'operator@smpos.local'],
            [
                'name'     => 'Luigi Verdi',
                'password' => Hash::make('password'),
                'active'   => true,
            ]
        );
        $operator->assignRole('operator');

        // Store demo
        $store = Store::firstOrCreate(
            ['slug' => 'demo-store'],
            [
                'owner_id'           => $owner->id,
                'name'               => 'Demo Store',
                'address'            => 'Via Roma 1',
                'city'               => 'Milano',
                'zip_code'           => '20100',
                'country'            => 'Italia',
                'phone'              => '+39 02 1234567',
                'email'              => 'demo@smpos.local',
                'vat_number'         => '12345678901',
                'fiscal_code'        => '12345678901',
                'sdi_recipient_code' => '0000000',
                'active'             => true,
            ]
        );

        // Assegna operator allo store
        $store->operators()->syncWithoutDetaching([$operator->id]);

        // Cassa
        $register = CashRegister::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'Cassa 1'],
            ['location' => 'Piano terra', 'active' => true]
        );

        // Categorie
        $catFood = Category::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'Alimentari'],
            ['color' => '#22c55e', 'sort_order' => 1]
        );
        $catDrink = Category::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'Bevande'],
            ['color' => '#3b82f6', 'sort_order' => 2]
        );
        $catElec = Category::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'Elettronica'],
            ['color' => '#f59e0b', 'sort_order' => 3]
        );

        // Prodotti demo
        $products = [
            ['name' => 'Pane 500g', 'sku' => 'PANE500', 'purchase_price' => 0.50, 'sale_price' => 1.20, 'vat_rate' => 4, 'unit' => 'pz', 'category_id' => $catFood->id],
            ['name' => 'Mozzarella 125g', 'sku' => 'MOZZ125', 'purchase_price' => 0.80, 'sale_price' => 1.50, 'vat_rate' => 10, 'unit' => 'pz', 'category_id' => $catFood->id],
            ['name' => 'Prosciutto cotto 100g', 'sku' => 'PROC100', 'purchase_price' => 1.20, 'sale_price' => 2.80, 'vat_rate' => 10, 'unit' => 'pz', 'category_id' => $catFood->id],
            ['name' => 'Acqua 1.5L', 'sku' => 'ACQ15', 'purchase_price' => 0.20, 'sale_price' => 0.50, 'vat_rate' => 10, 'unit' => 'bt', 'category_id' => $catDrink->id],
            ['name' => 'Coca Cola 33cl', 'sku' => 'COCA33', 'purchase_price' => 0.60, 'sale_price' => 1.30, 'vat_rate' => 22, 'unit' => 'bt', 'category_id' => $catDrink->id],
            ['name' => 'Vino Rosso 75cl', 'sku' => 'VINO75', 'purchase_price' => 3.00, 'sale_price' => 7.50, 'vat_rate' => 22, 'unit' => 'bt', 'category_id' => $catDrink->id],
            ['name' => 'Cavo USB-C', 'sku' => 'USBC01', 'purchase_price' => 2.00, 'sale_price' => 8.99, 'vat_rate' => 22, 'unit' => 'pz', 'category_id' => $catElec->id],
            ['name' => 'Cuffie Bluetooth', 'sku' => 'CUFF01', 'purchase_price' => 15.00, 'sale_price' => 39.99, 'vat_rate' => 22, 'unit' => 'pz', 'category_id' => $catElec->id],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['store_id' => $store->id, 'sku' => $productData['sku']],
                array_merge($productData, ['store_id' => $store->id, 'active' => true])
            );
        }
    }
}
