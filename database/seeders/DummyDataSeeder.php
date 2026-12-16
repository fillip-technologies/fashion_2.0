<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Schema;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $now = Carbon::now();

        // 0. Ensure Admin User & Create Customer Users (role = user)
        DB::table('users')->where('email', '!=', 'admin@gmail.com')->delete();
        
        $adminUser = DB::table('users')->where('email', 'admin@gmail.com')->first();
        if (!$adminUser) {
            $adminId = DB::table('users')->insertGetId([
                'firstname' => 'Admin',
                'lastname' => 'User',
                'email' => 'admin@gmail.com',
                'password' => '$2y$12$m52UtkHF5YZ4NrtfDkqai.5aVENDoMBxoWeLxp.CjJxdb3AUnZyhG', // admin123
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            $adminId = $adminUser->id;
        }

        $customer1 = DB::table('users')->insertGetId([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+15551234501',
            'city' => 'New York',
            'state' => 'NY',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'created_at' => $now->subDays(10),
            'updated_at' => $now->subDays(10),
        ]);

        $customer2 = DB::table('users')->insertGetId([
            'firstname' => 'Emma',
            'lastname' => 'Watson',
            'email' => 'emma.watson@example.com',
            'phone' => '+15551234502',
            'city' => 'Los Angeles',
            'state' => 'CA',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'created_at' => $now->subDays(7),
            'updated_at' => $now->subDays(7),
        ]);

        $customer3 = DB::table('users')->insertGetId([
            'firstname' => 'Michael',
            'lastname' => 'Jordan',
            'email' => 'michael.jordan@example.com',
            'phone' => '+15551234503',
            'city' => 'Chicago',
            'state' => 'IL',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'created_at' => $now->subDays(4),
            'updated_at' => $now->subDays(4),
        ]);

        $customer4 = DB::table('users')->insertGetId([
            'firstname' => 'Sophia',
            'lastname' => 'Taylor',
            'email' => 'sophia.taylor@example.com',
            'phone' => '+15551234504',
            'city' => 'Miami',
            'state' => 'FL',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'created_at' => $now->subDays(2),
            'updated_at' => $now->subDays(2),
        ]);
        DB::table('categories')->truncate();
        $catJackets = DB::table('categories')->insertGetId([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $catShirts = DB::table('categories')->insertGetId([
            'name' => 'Ready-to-Wear',
            'slug' => 'ready-to-wear',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $catTrousers = DB::table('categories')->insertGetId([
            'name' => 'Discover the Yarns',
            'slug' => 'discover-the-yarns',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $catAccessories = DB::table('categories')->insertGetId([
            'name' => 'Jackets',
            'slug' => 'jackets',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $catDresses = DB::table('categories')->insertGetId([
            'name' => 'Dresses',
            'slug' => 'dresses',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $catSweaters = DB::table('categories')->insertGetId([
            'name' => 'Sweaters',
            'slug' => 'sweaters',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. SubCategories
        DB::table('sub_categories')->truncate();
        $subShawls = DB::table('sub_categories')->insertGetId([
            'category_id' => $catJackets,
            'name' => 'Shawls',
            'slug' => 'shawls',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subHatsCaps = DB::table('sub_categories')->insertGetId([
            'category_id' => $catJackets,
            'name' => 'Hats & Caps',
            'slug' => 'hats-and-caps',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subGloves = DB::table('sub_categories')->insertGetId([
            'category_id' => $catJackets,
            'name' => 'Gloves',
            'slug' => 'gloves',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subJackets = DB::table('sub_categories')->insertGetId([
            'category_id' => $catShirts,
            'name' => 'Jackets',
            'slug' => 'jackets',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subOvercoats = DB::table('sub_categories')->insertGetId([
            'category_id' => $catShirts,
            'name' => 'Overcoats',
            'slug' => 'overcoats',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subBlazers = DB::table('sub_categories')->insertGetId([
            'category_id' => $catShirts,
            'name' => 'Blazers',
            'slug' => 'blazers',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subPashmina = DB::table('sub_categories')->insertGetId([
            'category_id' => $catTrousers,
            'name' => 'Pashmina',
            'slug' => 'pashmina',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subLinen = DB::table('sub_categories')->insertGetId([
            'category_id' => $catTrousers,
            'name' => 'Linen',
            'slug' => 'linen',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subYak = DB::table('sub_categories')->insertGetId([
            'category_id' => $catTrousers,
            'name' => 'Yak',
            'slug' => 'yak',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subWool = DB::table('sub_categories')->insertGetId([
            'category_id' => $catTrousers,
            'name' => 'Wool',
            'slug' => 'wool',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. Colors
        DB::table('colors')->truncate();
        $colorsList = [
            ['name' => 'Black', 'code' => '#000000'],
            ['name' => 'Navy Blue', 'code' => '#1B2A4A'],
            ['name' => 'Olive Green', 'code' => '#4A5D4E'],
            ['name' => 'Burgundy Red', 'code' => '#800020'],
            ['name' => 'Tan Camel', 'code' => '#C19A6B'],
            ['name' => 'Emerald Green', 'code' => '#004B23'],
            ['name' => 'Sapphire Blue', 'code' => '#0F52BA'],
            ['name' => 'Charcoal Grey', 'code' => '#36454F'],
            ['name' => 'Terracotta', 'code' => '#E2725B'],
            ['name' => 'Ivory Cream', 'code' => '#F5F5DC'],
            ['name' => 'Mustard Gold', 'code' => '#DAA520'],
            ['name' => 'Plum Purple', 'code' => '#701C45'],
        ];
        $colorIds = [];
        foreach ($colorsList as $cData) {
            $colorIds[] = DB::table('colors')->insertGetId([
                'name' => $cData['name'],
                'code' => $cData['code'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 4. Sizes
        DB::table('sizes')->truncate();
        $sizeS = DB::table('sizes')->insertGetId(['name' => 'S', 'size_magerment' => 'Chest: 36-38"', 'created_at' => $now, 'updated_at' => $now]);
        $sizeM = DB::table('sizes')->insertGetId(['name' => 'M', 'size_magerment' => 'Chest: 38-40"', 'created_at' => $now, 'updated_at' => $now]);
        $sizeL = DB::table('sizes')->insertGetId(['name' => 'L', 'size_magerment' => 'Chest: 40-42"', 'created_at' => $now, 'updated_at' => $now]);
        $sizeXL = DB::table('sizes')->insertGetId(['name' => 'XL', 'size_magerment' => 'Chest: 42-44"', 'created_at' => $now, 'updated_at' => $now]);

        // 5. Products
        DB::table('products')->truncate();
        DB::table('product_images')->truncate();
        DB::table('product_variants')->truncate();

        $productsData = [
            [
                'category_id' => $catJackets,
                'sub_category_id' => $subLeather,
                'name' => 'Heritage Biker Leather Jacket',
                'slug' => 'heritage-biker-leather-jacket',
                'description' => 'Premium handcrafted full-grain leather jacket with asymmetrical zip closure and quilted shoulder paneling.',
                'price' => 14999.00,
                'sale_price' => 12999.00,
                'sku' => 'JKT-LTHR-001',
                'stock' => 35,
                'thumbnail' => 'thumbnails/jacket1.jpg',
                'gallery' => ['images/jacket1.jpg', 'images/bomber1.jpg'],
                'status' => 1,
                'delivery' => '3-5 Business Days',
                'material_breakdown' => '100% Genuine Lambskin Leather, Satin Lining',
                'product_story' => 'Crafted for timeless style and rugged durability.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Luxury Dust Bag & Hard Cover Box',
                'the_line' => 'Heritage Outerwear Line',
            ],
            [
                'category_id' => $catJackets,
                'sub_category_id' => $subDenim,
                'name' => 'Vintage Wash Denim Jacket',
                'slug' => 'vintage-wash-denim-jacket',
                'description' => 'Classic trucker denim jacket featuring a distressed vintage wash and branded metal buttons.',
                'price' => 5499.00,
                'sale_price' => 4499.00,
                'sku' => 'JKT-DNM-002',
                'stock' => 50,
                'thumbnail' => 'thumbnails/denim1.jpg',
                'gallery' => ['images/denim1.jpg'],
                'status' => 1,
                'delivery' => '3-5 Business Days',
                'material_breakdown' => '98% Cotton, 2% Elastane Heavyweight Denim',
                'product_story' => 'Reimagined from vintage classic trucker designs.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Eco-friendly Recycled Polybag',
                'the_line' => 'Denim Essentials',
            ],
            [
                'category_id' => $catShirts,
                'sub_category_id' => $subCasualShirts,
                'name' => 'Tailored Oxford Cotton Shirt',
                'slug' => 'tailored-oxford-cotton-shirt',
                'description' => 'Breathable 100% organic cotton shirt with button-down collar and slim tailored silhouette.',
                'price' => 3299.00,
                'sale_price' => 2799.00,
                'sku' => 'SHRT-OXF-003',
                'stock' => 60,
                'thumbnail' => 'thumbnails/shirt1.jpg',
                'gallery' => ['images/shirt1.jpg'],
                'status' => 1,
                'delivery' => '2-4 Business Days',
                'material_breakdown' => '100% Organic Oxford Cotton',
                'product_story' => 'Designed for everyday smart casual elegance.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Signature Shirt Box',
                'the_line' => 'Casual Tailoring',
            ],
            [
                'category_id' => $catTrousers,
                'sub_category_id' => $subChinos,
                'name' => 'Slim Fit Stretch Chino Trousers',
                'slug' => 'slim-fit-stretch-chino-trousers',
                'description' => 'Versatile stretch cotton chinos with slanted side pockets and clean rear welt pockets.',
                'price' => 3999.00,
                'sale_price' => 3299.00,
                'sku' => 'TRSR-CHN-004',
                'stock' => 45,
                'thumbnail' => 'thumbnails/trouser1.jpg',
                'gallery' => ['images/trouser1.jpg'],
                'status' => 1,
                'delivery' => '3-5 Business Days',
                'material_breakdown' => '97% Twill Cotton, 3% Spandex',
                'product_story' => 'Engineered for flexibility and sharp looks all day.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Standard Garment Bag',
                'the_line' => 'Everyday Bottomwear',
            ],
            [
                'category_id' => $catAccessories,
                'sub_category_id' => $subLeather,
                'name' => 'Italian Full Grain Leather Belt',
                'slug' => 'italian-full-grain-leather-belt',
                'description' => 'Hand-finished Italian leather belt with brushed brass buckle and burnished edges.',
                'price' => 2499.00,
                'sale_price' => 1999.00,
                'sku' => 'ACC-BLT-005',
                'stock' => 80,
                'thumbnail' => 'thumbnails/belt1.jpg',
                'gallery' => ['images/belt1.jpg'],
                'status' => 1,
                'delivery' => '2-4 Business Days',
                'material_breakdown' => '100% Italian Full-Grain Cowhide Leather',
                'product_story' => 'Tanned in Tuscany using natural vegetable tannins.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Velvet Gift Pouch & Gift Box',
                'the_line' => 'Leather Accessories',
            ],
            [
                'category_id' => $catDresses,
                'sub_category_id' => $subCasualShirts,
                'name' => 'Silk Evening Satin Dress',
                'slug' => 'silk-evening-satin-dress',
                'description' => 'Graceful floor-length satin dress with draped cowl neckline and subtle side leg slit.',
                'price' => 8999.00,
                'sale_price' => 7499.00,
                'sku' => 'DRS-SLK-006',
                'stock' => 25,
                'thumbnail' => 'thumbnails/dress1.jpg',
                'gallery' => ['images/dress1.jpg'],
                'status' => 1,
                'delivery' => '3-5 Business Days',
                'material_breakdown' => '100% Mulberry Silk Satin',
                'product_story' => 'An understated statement piece for gala events.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Luxury Garment Hanger & Bag',
                'the_line' => 'Evening Couture',
            ],
            [
                'category_id' => $catSweaters,
                'sub_category_id' => $subCasualShirts,
                'name' => 'Pure Cashmere Crewneck Sweater',
                'slug' => 'pure-cashmere-crewneck-sweater',
                'description' => 'Ultra-soft Mongolian cashmere knit sweater with ribbed cuffs and hem.',
                'price' => 9999.00,
                'sale_price' => 8499.00,
                'sku' => 'SWTR-CSH-007',
                'stock' => 30,
                'thumbnail' => 'thumbnails/sweater1.jpg',
                'gallery' => ['images/sweater1.jpg'],
                'status' => 1,
                'delivery' => '3-5 Business Days',
                'material_breakdown' => '100% 2-ply Mongolian Cashmere',
                'product_story' => 'The ultimate luxury layer for cold seasons.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Soft Cashmere Storage Bag',
                'the_line' => 'Luxury Knitwear',
            ],
            [
                'category_id' => $catJackets,
                'sub_category_id' => $subLeather,
                'name' => 'Urban Bomber Flight Jacket',
                'slug' => 'urban-bomber-flight-jacket',
                'description' => 'Modern aviator bomber jacket featuring thermal lining and heavy utility arm pocket.',
                'price' => 6999.00,
                'sale_price' => 5999.00,
                'sku' => 'JKT-BMB-008',
                'stock' => 40,
                'thumbnail' => 'thumbnails/bomber1.jpg',
                'gallery' => ['images/bomber1.jpg'],
                'status' => 1,
                'delivery' => '3-5 Business Days',
                'material_breakdown' => 'Water-Resistant Nylon Shell, Polyester Filling',
                'product_story' => 'Inspired by classical military flight jackets.',
                'payment' => 'Credit/Debit Card, UPI, NetBanking, COD',
                'packaging' => 'Standard Garment Cover',
                'the_line' => 'Urban Outerwear',
            ],
        ];

        $insertedProductIds = [];

        foreach ($productsData as $p) {
            $gallery = $p['gallery'];
            unset($p['gallery']);
            $p['created_at'] = $now;
            $p['updated_at'] = $now;

            $pid = DB::table('products')->insertGetId($p);
            $insertedProductIds[] = $pid;

            // Product Images Gallery
            foreach ($gallery as $img) {
                DB::table('product_images')->insert([
                    'product_id' => $pid,
                    'image' => $img,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Product Variants (Color + Size combinations)
            DB::table('product_variants')->insert([
                'product_id' => $pid,
                'color_id' => $colBlack,
                'size_id' => $sizeM,
                'sku' => $p['sku'] . '-BLK-M',
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
                'stock' => 15,
                'image' => 'product_variant/' . basename($p['thumbnail']),
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('product_variants')->insert([
                'product_id' => $pid,
                'color_id' => $colNavy,
                'size_id' => $sizeL,
                'sku' => $p['sku'] . '-NVY-L',
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
                'stock' => 20,
                'image' => 'product_variant/' . basename($p['thumbnail']),
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 6. Orders and Order Items (For testing Admin Order Management)
        DB::table('orders')->truncate();
        DB::table('order_items')->truncate();

        $adminUser = DB::table('users')->where('email', 'admin@gmail.com')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $adminId,
            'order_number' => 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8)),
            'subtotal' => 17498.00,
            'shipping_charge' => 0.00,
            'discount' => 500.00,
            'tax' => 0.00,
            'total_amount' => 16998.00,
            'status' => 'confirmed',
            'customer_name' => 'Admin User',
            'customer_email' => 'admin@gmail.com',
            'customer_phone' => '+19876543210',
            'shipping_address' => '123 Fashion Avenue, Suite 400, New York, NY 10001',
            'created_at' => $now->subDays(1),
            'updated_at' => $now->subDays(1),
        ]);

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $insertedProductIds[0],
            'price' => 12999.00,
            'quantity' => 1,
            'total' => 12999.00,
            'created_at' => $now->subDays(1),
            'updated_at' => $now->subDays(1),
        ]);

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $insertedProductIds[1],
            'price' => 4499.00,
            'quantity' => 1,
            'total' => 4499.00,
            'created_at' => $now->subDays(1),
            'updated_at' => $now->subDays(1),
        ]);

        // 7. Customer Queries / Contacts (For testing Admin Queries List)
        DB::table('contacts')->truncate();
        DB::table('contacts')->insert([
            [
                'title' => 'Mr',
                'firstname' => 'Sarah',
                'lastname' => 'Connor',
                'email' => 'sarah@example.com',
                'phone' => '+15551234567',
                'query_type' => 'Shipping',
                'message' => 'Hello, I have a question regarding international shipping rates for the Heritage Leather Jacket.',
                'created_at' => $now->subHours(5),
                'updated_at' => $now->subHours(5),
            ],
            [
                'title' => 'Mr',
                'firstname' => 'David',
                'lastname' => 'Beckham',
                'email' => 'david@example.com',
                'phone' => '+15559876543',
                'query_type' => 'Product Availability',
                'message' => 'Can you confirm when size XL for the Pure Cashmere Crewneck will be back in stock?',
                'created_at' => $now->subHours(2),
                'updated_at' => $now->subHours(2),
            ],
        ]);

        // 8. Wishlist Items
        DB::table('wish_lists')->truncate();
        DB::table('wish_lists')->insert([
            'user_id' => $adminId,
            'product_id' => $insertedProductIds[0],
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('wish_lists')->insert([
            'user_id' => $adminId,
            'product_id' => $insertedProductIds[2],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
