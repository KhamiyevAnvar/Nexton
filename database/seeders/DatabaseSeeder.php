<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\ProductDetail;
use App\Models\ProductDetailPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $currentDateTime = now();  // Current date and time (timestamp)


        \App\Models\User::factory()->create([
            'firstname' => 'Admin',
            'lastname' => 'Admin',
            'phone' => fake()->numberBetween($int1 = 0, $int2 = 9999999),
            // 'photo' => fake()->text($max = 100),
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'role' => 1,
            'password' => Hash::make('12345678')
        ]);

        \App\Models\User::factory()->create([
            'firstname' => 'Ənvər',
            'lastname' => 'Xamiyev',
            'phone' => fake()->numberBetween($int1 = 0, $int2 = 9999999),
            // 'photo' => fake()->text($max = 100),
            'email' => 'user@gmail.com',
            'role' => 0,
            'email_verified_at' => now(),
            'password' => Hash::make('12345678')
        ]);



        \App\Models\User::factory(8)->create();
        \App\Models\Card::factory(5)->create();
        \App\Models\Notification::factory(10)->create();
        \App\Models\Product::factory(10)->create();
        // \App\Models\Tag::factory(10)->create();
        $tags = ['New', 'Fashion', 'Trend', 'Discount'];;
        $tagsArray = [];
        foreach ($tags as  $value) {
            $tagsArray[] = [
                'name' => $value,
                'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
                'updated_at' => $currentDateTime,
                'created_at' => $currentDateTime,
            ];
        }
        \App\Models\Tag::insert($tagsArray);
        // \App\Models\Size::factory(100)->create();
        $sizes = ['26mm', '36mm', '38mm', '46mm'];
        $sizesArray = [];
        foreach ($sizes as  $value) {
            $sizesArray[] = [
                'name' => $value,
                'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
                'updated_at' => $currentDateTime,
                'created_at' => $currentDateTime,
            ];
        }
        \App\Models\Size::insert($sizesArray);
        // \App\Models\Color::factory(100)->create();
        $colors =  [
            'Black' => '#545468',
            'Gold' => '#d3bb51',
            'Gray' => '#dddddd',
            'Brown' => '#8b572a',
            'White' => '#fff',
            'Red' => '#de001b',
            'Navy blue' => '#1f3897',
            'Blue' => '#71b2ff',
            'Metallic' => '#c27e57',
            'Pink' => '#ffa8e7',
            'Yellow' => '#ffe500',
            'Turquoise' => '#46c49e',
            'Orange' => '#f5a623',
            'Green' => '#7ed321',
            'Claret Red' => '#a52c36',
        ];
        $colorsArray = [];
        foreach ($colors as $key => $value) {
            $colorsArray[] = [
                'name' => $key,
                'hex_code' => $value,
                'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
                'updated_at' => $currentDateTime,
                'created_at' => $currentDateTime,
            ];
        }
        \App\Models\Color::insert($colorsArray);
        // \App\Models\Category::factory(100)->create();
        $category =  [
            'Casio',
            'Guess',
            'Lacoste',
            'Swatch',
            'Daniel Klein',
            'Ferrucci',
            'Fossil',
            'Seiko',
            'Adidas',
        ];
        $categoryArray = [];
        foreach ($category as  $value) {
            $categoryArray[] = [
                'name' => $value,
                'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
                'updated_at' => $currentDateTime,
                'created_at' => $currentDateTime,
            ];
        }
        \App\Models\Category::insert($categoryArray);
        // \App\Models\Material::factory(50)->create();
        $material = [
            'Polad',
            'Plastik',
            'Keramika'
        ];
        $materialArray = [];
        foreach ($material as  $value) {
            $materialArray[] = [
                'name' => $value,
                'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
                'updated_at' => $currentDateTime,
                'created_at' => $currentDateTime,
            ];
        }
        \App\Models\Material::insert($materialArray);

        \App\Models\Address::factory(10)->create();

        \App\Models\ProductDetail::factory(50)->create();
        // 

        $images = File::allFiles(storage_path('app/public/products'));

        $productDetails = ProductDetail::all();

        foreach ($productDetails as $detail) {

            $randomImages = collect($images)->random(3);

            foreach ($randomImages as $image) {
                $fullPath = $image->getPathname();


                $relativePath = str_replace(
                    storage_path('app/public/'),
                    '/storage' . '/',
                    $fullPath
                );

                $relativePath = str_replace('\\', '/', $relativePath);
                ProductDetailPhoto::create([
                    'product_detail_id' => $detail->id,
                    'photo' => $relativePath,


                ]);
            }
        }

        // 
        \App\Models\ProductDetailStar::factory(15)->create(); // +
    }
}