<?php

namespace Database\Seeders;

use App\BusinessCategory;
use Illuminate\Database\Seeder;

class BusinessCategorySeeder extends Seeder
{
    /**
     * Every shop / business type the platform can be registered for.
     * Grouped so the registration form renders optgroups.
     */
    public static function catalogue()
    {
        return [
            'Retail & Trade' => [
                ['Mobile Phone Shop', 'mobile-shop'],
                ['Mobile Accessories Shop', 'mobile-accessories'],
                ['Electronics Store', 'electronics'],
                ['Computer & IT Store', 'computer-store'],
                ['Grocery Store', 'grocery'],
                ['Supermarket', 'supermarket'],
                ['Pharmacy', 'pharmacy'],
                ['Fashion & Clothing Store', 'clothing'],
                ['Shoe Store', 'shoe-store'],
                ['Jewellery Shop', 'jewellery'],
                ['Cosmetics & Beauty Shop', 'cosmetics'],
                ['Furniture Store', 'furniture'],
                ['Hardware & Building Materials', 'hardware'],
                ['Stationery & Book Shop', 'stationery'],
                ['Toys & Kids Store', 'toys'],
                ['Sports & Outdoor Store', 'sports'],
                ['Pet Shop', 'pet-shop'],
                ['Flower Shop', 'flower-shop'],
                ['Gift & Novelty Shop', 'gift-shop'],
                ['Optical Shop', 'optical'],
                ['Watch Shop', 'watch-shop'],
                ['Fabric & Tailoring Supplies', 'fabric'],
                ['Auto Parts Store', 'auto-parts'],
                ['Paint & Sanitary Store', 'paint-sanitary'],
                ['Agricultural Supplies', 'agri-supplies'],
                ['Mobile Repair Shop', 'mobile-repair'],
                ['Bicycle Shop', 'bicycle'],
            ],
            'Food & Beverage' => [
                ['Restaurant', 'restaurant'],
                ['Fast Food Outlet', 'fast-food'],
                ['Cafe & Coffee Shop', 'cafe'],
                ['Bakery & Confectionery', 'bakery'],
                ['Catering Service', 'catering'],
                ['Juice & Smoothie Bar', 'juice-bar'],
                ['Dairy & Sweets Shop', 'dairy-sweets'],
                ['Cloud Kitchen', 'cloud-kitchen'],
            ],
            'Beauty & Personal Care' => [
                ['Barbershop', 'barbershop'],
                ['Beauty Salon & Spa', 'salon-spa'],
                ['Tailor & Boutique', 'tailor'],
                ['Laundry & Dry Cleaning', 'laundry'],
                ['Cosmetic Clinic', 'cosmetic-clinic'],
                ['Massage & Wellness', 'massage'],
            ],
            'Health & Medical' => [
                ['Clinic & Diagnostic Centre', 'clinic'],
                ['Dental Clinic', 'dental'],
                ['Physiotherapy Centre', 'physiotherapy'],
                ['Veterinary Clinic', 'veterinary'],
                ['Eye Care Centre', 'eye-care'],
            ],
            'Services' => [
                ['Car Wash & Detailing', 'car-wash'],
                ['Electronics Repair Centre', 'repair-center'],
                ['Printing & Photocopy', 'printing'],
                ['Photography Studio', 'photography'],
                ['Cleaning Service', 'cleaning'],
                ['Courier & Delivery', 'courier'],
                ['Event & Wedding Planner', 'event-planner'],
                ['Travel Agency', 'travel-agency'],
                ['Real Estate Agency', 'real-estate'],
                ['IT & Software Services', 'it-services'],
                ['Digital Marketing Agency', 'digital-marketing'],
                ['Security Service', 'security'],
                ['Car Rental', 'car-rental'],
                ['Legal & Consultancy', 'consultancy'],
            ],
            'Education' => [
                ['School', 'school'],
                ['Coaching Centre', 'coaching'],
                ['Training Institute', 'training'],
                ['Driving School', 'driving-school'],
                ['Language School', 'language-school'],
            ],
            'Fitness & Leisure' => [
                ['Gym & Fitness Club', 'gym'],
                ['Yoga Studio', 'yoga'],
                ['Swimming Pool', 'swimming'],
                ['Games & Arcade', 'arcade'],
                ['Sports Academy', 'sports-academy'],
            ],
            'Hospitality' => [
                ['Hotel & Resort', 'hotel'],
                ['Guest House', 'guest-house'],
                ['Banquet Hall', 'banquet'],
            ],
            'Wholesale & Manufacturing' => [
                ['Wholesale & Distribution', 'wholesale'],
                ['Manufacturing Unit', 'manufacturing'],
                ['Construction Company', 'construction'],
                ['Transport & Logistics', 'transport'],
                ['Pharmaceutical Distributor', 'pharma-distributor'],
            ],
        ];
    }

    public function run()
    {
        $order = 0;

        foreach (self::catalogue() as $group => $categories) {
            foreach ($categories as [$name, $slug]) {
                BusinessCategory::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'group_name' => $group,
                        'sort_order' => $order++,
                        'is_active' => 1,
                    ]
                );
            }
        }
    }
}
