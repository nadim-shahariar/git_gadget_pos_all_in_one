<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Demo mode
    |--------------------------------------------------------------------------
    |
    | When enabled, /demo lists every business category and gives a one-click
    | login into a pre-seeded shop of that category. Turn it off before you
    | hand the installation to a real customer.
    |
    */

    'enabled' => env('DEMO_MODE', true),

    'password' => 'demo1234',

    'sales_count' => 18,
    'purchase_count' => 4,

    'currency_id' => 2, // USD
    'time_zone' => 'Asia/Dhaka',

    /*
    |--------------------------------------------------------------------------
    | Sample catalogue per business category
    |--------------------------------------------------------------------------
    |
    | name => selling price. Used to seed a demo shop the first time somebody
    | opens it, so every category has something to click through in the POS.
    |
    */

    'products' => [
        'mobile-shop' => [
            'iPhone 15 128GB' => 999, 'Samsung Galaxy S24 256GB' => 899,
            'Xiaomi Redmi Note 13' => 219, 'Realme C67' => 179,
            'Oppo A78' => 229, 'Vivo Y28' => 199,
            'Screen Protector (Tempered)' => 6, '65W Fast Charger' => 25,
        ],
        'mobile-accessories' => [
            'Bluetooth Earbuds Pro' => 45, 'Power Bank 20000mAh' => 32,
            'USB-C to Lightning Cable 2m' => 12, 'Magnetic Phone Holder' => 15,
            'Aramid Fibre Case' => 28, 'Smart Watch Strap' => 18,
            'Wireless Charging Pad' => 22, 'Car Charger Dual Port' => 14,
        ],
        'mobile-repair' => [
            'Screen Replacement' => 79, 'Battery Replacement' => 39,
            'Charging Port Repair' => 29, 'Water Damage Cleaning' => 49,
            'Software / Flashing' => 25, 'Back Glass Replacement' => 45,
        ],
        'electronics' => [
            'Smart TV 43" 4K' => 449, 'Split AC 1.5 Ton' => 699,
            'Refrigerator 340L' => 849, 'Washing Machine 8kg' => 599,
            'Microwave Oven 25L' => 189, 'Blender 2L' => 69,
            'Electric Kettle 1.8L' => 29, 'Rice Cooker 2.8L' => 79,
        ],
        'clothing' => [
            'Cotton Panjabi (M)' => 35, 'Slim Fit Jeans 32' => 42,
            'Formal Shirt (L)' => 28, 'Polo T-Shirt' => 22,
            'Saree - Katan Silk' => 89, 'Three Piece Set' => 65,
            'Hoodie - Fleece' => 38, 'Kids T-Shirt 6-8Y' => 12,
        ],
        'shoe-store' => [
            'Sneakers - Running' => 69, 'Formal Leather Shoe' => 85,
            'Sandals - Comfort' => 29, 'School Shoe Black' => 32,
            'Sports Cleats' => 55, 'Slippers - Rubber' => 9,
        ],
        'grocery' => [
            'Miniket Rice 5kg' => 8.5, 'Soybean Oil 2L' => 4.2,
            'Sugar 1kg' => 1.3, 'Red Lentil 1kg' => 1.8,
            'Tea Pack 400g' => 3.4, 'Salt 1kg' => 0.6,
            'Eggs (Dozen)' => 1.5, 'Milk Powder 500g' => 4.9,
        ],
        'pharmacy' => [
            'Paracetamol 500mg (10)' => 0.8, 'Antibiotic Capsule (10)' => 3.5,
            'Antacid Syrup 200ml' => 2.2, 'Vitamin C 1000mg (30)' => 5.5,
            'Cough Syrup 100ml' => 2.8, 'Bandage Roll' => 1.1,
            'Face Mask (50pcs)' => 4.0, 'Thermometer Digital' => 9.5,
        ],
        'restaurant' => [
            'Beef Biryani' => 6.5, 'Chicken Roast' => 5.0,
            'Naan Bread' => 0.6, 'Chicken Burger' => 4.5,
            'Fried Rice' => 3.8, 'Prawn Curry' => 8.5,
            'Soft Drink 250ml' => 0.7, 'Firni (Dessert)' => 1.5,
        ],
        'fast-food' => [
            'Chicken Cheese Burger' => 4.2, 'Beef Patty Burger' => 4.8,
            'French Fries (Large)' => 2.2, 'Chicken Nuggets (6)' => 3.4,
            'Pizza Slice' => 3.0, 'Wrap - Grilled Chicken' => 4.0,
            'Combo Meal 1' => 7.5, 'Cola 500ml' => 1.2,
        ],
        'cafe' => [
            'Espresso Single' => 1.8, 'Cappuccino' => 2.6,
            'Latte' => 2.8, 'Cold Brew 400ml' => 3.2,
            'Cheese Cake Slice' => 3.5, 'Croissant' => 2.0,
            'Club Sandwich' => 4.5, 'Green Tea' => 1.5,
        ],
        'bakery' => [
            'Birthday Cake 1lb' => 12, 'Chocolate Brownie (4)' => 4.5,
            'Cream Bun (6)' => 2.0, 'Bread Loaf Large' => 1.4,
            'Butter Cookies 250g' => 3.2, 'Croissant (4)' => 3.8,
            'Muffin - Vanilla' => 1.6, 'Puff Pastry' => 1.1,
        ],
        'barbershop' => [
            'Hair Cut - Classic' => 5, 'Hair Cut + Beard' => 8,
            'Beard Trim & Shape' => 4, 'Head Massage 20min' => 6,
            'Hair Wash & Dry' => 4, 'Kids Hair Cut' => 3.5,
            'Facial Cleanup' => 10, 'Hair Colour' => 15,
        ],
        'salon-spa' => [
            'Facial - Deep Cleansing' => 25, 'Hair Spa 45min' => 30,
            'Manicure' => 12, 'Pedicure' => 15,
            'Full Body Massage 60min' => 45, 'Bridal Makeup' => 120,
            'Waxing - Full Arms' => 10, 'Hair Cutting & Styling' => 18,
        ],
        'tailor' => [
            'Panjabi Stitching' => 18, 'Shirt Stitching' => 12,
            'Pant Stitching' => 15, 'Blouse Stitching' => 14,
            'Suit Alteration' => 8, 'Saree Fall & Pico' => 6,
            'Bridal Dress Stitching' => 150, 'Uniform Set' => 20,
        ],
        'gym' => [
            'Monthly Membership' => 30, 'Quarterly Membership' => 80,
            'Yearly Membership' => 260, 'Personal Trainer (10 sessions)' => 150,
            'Zumba Class (8)' => 40, 'Locker Fee - Monthly' => 5,
            'Body Composition Test' => 10, 'Whey Protein 2lb' => 55,
        ],
        'furniture' => [
            'Three Seater Sofa' => 480, 'Dining Table 6 Seater' => 620,
            'Queen Size Bed' => 540, 'Wardrobe 4 Door' => 420,
            'Office Chair - Mesh' => 95, 'Study Table' => 120,
            'Coffee Table' => 85, 'Bookshelf 5 Tier' => 110,
        ],
        'jewellery' => [
            'Gold Chain 22K (5g)' => 380, 'Gold Ring 21K (3g)' => 230,
            'Silver Necklace' => 45, 'Diamond Pendant' => 620,
            'Bangle Set - Gold' => 780, 'Earrings - Pearl' => 55,
        ],
        'cosmetics' => [
            'Foundation Liquid 30ml' => 18, 'Lipstick Matte' => 12,
            'Compact Powder' => 10, 'Eyeliner Pen' => 7,
            'Face Wash 100ml' => 9, 'Sunscreen SPF50' => 15,
            'Perfume 50ml' => 45, 'Hair Oil 200ml' => 8,
        ],
        'hardware' => [
            'Cement Bag 50kg' => 5.5, 'Steel Rod 12mm (10ft)' => 6.2,
            'PVC Pipe 4" 10ft' => 4.8, 'Electric Wire 100m' => 28,
            'Door Lock - Mortise' => 12, 'Paint 4L (Interior)' => 22,
            'Wall Switch 3 Gang' => 3.5, 'Sand 1 cft' => 1.2,
        ],
        'stationery' => [
            'A4 Paper Ream 500' => 4.5, 'Ball Pen (10)' => 2.5,
            'Pencil HB (10)' => 1.8, 'Notebook 200pg' => 2.0,
            'Calculator Scientific' => 15, 'File Folder' => 1.2,
            'Whiteboard Marker (4)' => 3.0, 'School Bag' => 12,
        ],
        'optical' => [
            'Thin Frame Spectacle' => 45, 'Anti-Glare Lens' => 35,
            'Progressive Lens' => 120, 'Sunglasses UV400' => 38,
            'Contact Lens (Monthly)' => 12, 'Lens Solution 100ml' => 6,
        ],
        'laundry' => [
            'Shirt Wash & Iron' => 2.5, 'Suit Dry Clean' => 8,
            'Bed Sheet Set' => 6, 'Curtain Panel' => 5,
            'Blanket Wash' => 9, 'Saree Dry Clean' => 7,
        ],
        'car-wash' => [
            'Exterior Wash' => 8, 'Full Wash + Interior' => 18,
            'Engine Bay Cleaning' => 25, 'Polish & Wax' => 35,
            'Cabin Sanitisation' => 12, 'Ceramic Coating' => 180,
        ],
        'pet-shop' => [
            'Cat Food 1.5kg' => 14, 'Dog Food 3kg' => 22,
            'Cat Litter 5L' => 8, 'Pet Shampoo 250ml' => 7,
            'Chew Toy' => 4, 'Bird Cage Medium' => 28,
        ],
        'flower-shop' => [
            'Rose Bouquet (12)' => 18, 'Mixed Bouquet' => 25,
            'Orchid Plant' => 30, 'Wedding Decoration' => 250,
            'Indoor Plant Pot' => 12, 'Gift Hamper' => 40,
        ],
    ],

    'fallback_products' => [
        'Standard Item' => 20, 'Premium Item' => 55, 'Economy Item' => 10,
        'Service Charge - Basic' => 15, 'Service Charge - Premium' => 40,
        'Monthly Package' => 60,
    ],

    'customers' => [
        'Walk-in Customer', 'Rahim Uddin', 'Nusrat Jahan', 'Tanvir Ahmed',
        'Fatima Akter', 'Shakil Khan', 'Ayesha Siddika', 'Mizanur Rahman',
    ],

    'suppliers' => [
        'Global Traders', 'Prime Distributors', 'City Wholesale',
    ],
];
