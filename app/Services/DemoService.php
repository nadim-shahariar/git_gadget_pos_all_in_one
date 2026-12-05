<?php

namespace App\Services;

use App\Business;
use App\BusinessCategory;
use App\User;
use App\Utils\BusinessUtil;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

/**
 * Builds a ready-to-explore demo shop for a business category.
 *
 * The shop is created lazily — the first time somebody opens
 * /demo/{category} — and then reused, so the demo page stays instant.
 */
class DemoService
{
    protected $businessUtil;

    public function __construct(BusinessUtil $businessUtil)
    {
        $this->businessUtil = $businessUtil;
    }

    public function usernameFor(BusinessCategory $category)
    {
        return 'demo_'.str_replace('-', '_', $category->slug);
    }

    /**
     * Returns the demo owner for a category, creating the shop on first use.
     */
    public function ensureShop(BusinessCategory $category)
    {
        $username = $this->usernameFor($category);

        $existing = User::where('username', $username)->first();
        if ($existing && $existing->business_id) {
            $this->backfillHistory($existing);

            return $existing;
        }

        DB::beginTransaction();

        try {
            $user = User::create_user([
                'surname' => 'Demo',
                'first_name' => $category->name,
                'last_name' => '',
                'username' => $username,
                'email' => $username.'@demo.local',
                'password' => config('demo.password'),
                'language' => 'en',
            ]);

            $business = $this->businessUtil->createNewBusiness([
                'name' => $category->name.' (Demo)',
                'category_id' => $category->id,
                'owner_id' => $user->id,
                'start_date' => date('Y-m-d'),
                'currency_id' => config('demo.currency_id'),
                'time_zone' => config('demo.time_zone'),
                'fy_start_month' => 1,
                'accounting_method' => 'fifo',
                'tax_label_1' => 'VAT',
                'tax_number_1' => '0000000000',
                'enabled_modules' => ['purchases', 'add_sale', 'pos_sale', 'stock_transfers', 'stock_adjustment', 'expenses'],
            ]);

            $user->business_id = $business->id;
            $user->save();

            $this->businessUtil->newBusinessDefaultResources($business->id, $user->id);

            $location = $this->businessUtil->addLocation($business->id, [
                'name' => $category->name.' Demo Outlet',
                'country' => 'Bangladesh',
                'state' => 'Dhaka',
                'city' => 'Dhaka',
                'zip_code' => '1207',
                'landmark' => 'Demo Road',
                'mobile' => '01700000000',
                'website' => '',
            ]);

            Permission::create(['name' => 'location.'.$location->id]);

            $this->seedProducts($business->id, $location->id, $user->id, $category);
            $this->seedContacts($business->id, $user->id);
            $this->seedHistory($business, $location, $user->id);

            DB::commit();

            return $user->fresh();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function seedProducts($business_id, $location_id, $user_id, BusinessCategory $category)
    {
        $catalogue = config('demo.products.'.$category->slug, config('demo.fallback_products'));
        $unit_id = DB::table('units')->value('id');
        $sku_base = strtoupper(substr(preg_replace('/[^a-z]/i', '', $category->slug), 0, 3));
        $i = 0;

        foreach ($catalogue as $name => $price) {
            $i++;
            $sku = $sku_base.'-'.str_pad($i, 4, '0', STR_PAD_LEFT);
            $now = now();

            $product_id = DB::table('products')->insertGetId([
                'name' => $name,
                'business_id' => $business_id,
                'type' => 'single',
                'unit_id' => $unit_id,
                'enable_stock' => 1,
                'alert_quantity' => 5,
                'sku' => $sku,
                'barcode_type' => 'C128',
                'created_by' => $user_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $variation_group_id = DB::table('product_variations')->insertGetId([
                'name' => 'DUMMY',
                'product_id' => $product_id,
                'is_dummy' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $variation_id = DB::table('variations')->insertGetId([
                'name' => 'DUMMY',
                'product_id' => $product_id,
                'sub_sku' => $sku.'-01',
                'product_variation_id' => $variation_group_id,
                'default_purchase_price' => round($price * 0.7, 2),
                'dpp_inc_tax' => round($price * 0.7, 2),
                'profit_percent' => 30,
                'default_sell_price' => $price,
                'sell_price_inc_tax' => $price,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('variation_location_details')->insert([
                'product_id' => $product_id,
                'product_variation_id' => $variation_group_id,
                'variation_id' => $variation_id,
                'location_id' => $location_id,
                'qty_available' => 25,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    protected function seedContacts($business_id, $user_id)
    {
        $now = now();

        foreach (config('demo.customers') as $name) {
            DB::table('contacts')->insert([
                'business_id' => $business_id,
                'type' => 'customer',
                'name' => $name,
                'first_name' => $name,
                'contact_status' => 'active',
                'mobile' => '017'.str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
                'balance' => 0,
                'total_rp' => 0,
                'total_rp_used' => 0,
                'total_rp_expired' => 0,
                'is_default' => 0,
                'is_export' => 0,
                'created_by' => $user_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach (config('demo.suppliers') as $name) {
            DB::table('contacts')->insert([
                'business_id' => $business_id,
                'type' => 'supplier',
                'name' => $name,
                'supplier_business_name' => $name,
                'contact_status' => 'active',
                'mobile' => '018'.str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
                'balance' => 0,
                'total_rp' => 0,
                'total_rp_used' => 0,
                'total_rp_expired' => 0,
                'is_default' => 0,
                'is_export' => 0,
                'created_by' => $user_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }



    /**
     * Shops created before history seeding existed get filled in on next visit.
     */
    protected function backfillHistory(User $user)
    {
        $hasTransactions = DB::table('transactions')
            ->where('business_id', $user->business_id)
            ->exists();

        if ($hasTransactions) {
            return;
        }

        $business = Business::find($user->business_id);
        $location = DB::table('business_locations')->where('business_id', $user->business_id)->first();

        if (! $business || ! $location) {
            return;
        }

        DB::beginTransaction();

        try {
            $this->seedHistory($business, $location, $user->id);
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
        }
    }

    /**
     * Fills the shop with purchases, sales and payments so the dashboard,
     * POS lists, invoices and reports all have something to show.
     */
    protected function seedHistory($business, $location, $user_id)
    {
        $variations = DB::table('variations')
            ->join('products', 'products.id', '=', 'variations.product_id')
            ->where('products.business_id', $business->id)
            ->select('variations.id as variation_id', 'variations.product_id',
                'variations.default_sell_price as sell_price',
                'variations.default_purchase_price as cost')
            ->get();

        if ($variations->isEmpty()) {
            return;
        }

        $customers = DB::table('contacts')->where('business_id', $business->id)
            ->where('type', 'customer')->pluck('id')->all();
        $suppliers = DB::table('contacts')->where('business_id', $business->id)
            ->where('type', 'supplier')->pluck('id')->all();

        if (empty($customers)) {
            return;
        }

        // Stock in first.
        for ($i = 0; $i < (int) config('demo.purchase_count', 4); $i++) {
            $date = now()->subDays(random_int(5, 30))->setTime(random_int(9, 18), random_int(0, 59));
            $picked = $variations->shuffle()->take(min(3, $variations->count()));

            $total = 0;
            foreach ($picked as $v) {
                $total += random_int(5, 25) * (float) $v->cost;
            }

            $transaction_id = DB::table('transactions')->insertGetId([
                'business_id' => $business->id,
                'location_id' => $location->id,
                'type' => 'purchase',
                'status' => 'received',
                'payment_status' => 'paid',
                'contact_id' => $suppliers ? $suppliers[array_rand($suppliers)] : null,
                'ref_no' => 'DEMO-PO-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'transaction_date' => $date,
                'total_before_tax' => round($total, 2),
                'tax_amount' => 0,
                'discount_amount' => 0,
                'final_total' => round($total, 2),
                'exchange_rate' => 1,
                'created_by' => $user_id,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            foreach ($picked as $v) {
                $qty = random_int(5, 25);
                DB::table('purchase_lines')->insert([
                    'transaction_id' => $transaction_id,
                    'product_id' => $v->product_id,
                    'variation_id' => $v->variation_id,
                    'quantity' => $qty,
                    'purchase_price' => $v->cost,
                    'purchase_price_inc_tax' => $v->cost,
                    'item_tax' => 0,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                DB::table('variation_location_details')
                    ->where('variation_id', $v->variation_id)
                    ->where('location_id', $location->id)
                    ->increment('qty_available', $qty);
            }
        }

        // Then sales over the last three weeks.
        for ($i = 1; $i <= (int) config('demo.sales_count', 18); $i++) {
            $date = now()->subDays(random_int(0, 21))->setTime(random_int(9, 21), random_int(0, 59));
            $picked = $variations->shuffle()->take(min(3, $variations->count()));

            $rows = [];
            $total = 0;

            foreach ($picked as $v) {
                $qty = random_int(1, 3);
                $price = (float) $v->sell_price;
                $total += $qty * $price;

                $rows[] = [
                    'product_id' => $v->product_id,
                    'variation_id' => $v->variation_id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'unit_price_before_discount' => $price,
                    'unit_price_inc_tax' => $price,
                    'item_tax' => 0,
                    'created_at' => $date,
                    'updated_at' => $date,
                ];
            }

            $transaction_id = DB::table('transactions')->insertGetId([
                'business_id' => $business->id,
                'location_id' => $location->id,
                'type' => 'sell',
                'status' => 'final',
                'payment_status' => 'paid',
                'contact_id' => $customers[array_rand($customers)],
                'invoice_no' => 'DEMO-'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'transaction_date' => $date,
                'total_before_tax' => round($total, 2),
                'tax_amount' => 0,
                'discount_type' => 'percentage',
                'discount_amount' => 0,
                'final_total' => round($total, 2),
                'exchange_rate' => 1,
                'created_by' => $user_id,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            foreach ($rows as $row) {
                $row['transaction_id'] = $transaction_id;
                DB::table('transaction_sell_lines')->insert($row);

                DB::table('variation_location_details')
                    ->where('variation_id', $row['variation_id'])
                    ->where('location_id', $location->id)
                    ->update(['qty_available' => DB::raw('GREATEST(qty_available - '.$row['quantity'].', 0)')]);
            }

            DB::table('transaction_payments')->insert([
                'transaction_id' => $transaction_id,
                'business_id' => $business->id,
                'amount' => round($total, 2),
                'method' => 'cash',
                'paid_on' => $date,
                'created_by' => $user_id,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }

    /**
     * Categories grouped for the demo hub.
     */
    public function groupedCategories()
    {
        return BusinessCategory::where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group_name');
    }
}
