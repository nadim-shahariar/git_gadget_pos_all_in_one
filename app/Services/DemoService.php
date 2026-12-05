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
