<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\LidOption;
use App\Models\ProductLidOption;
use App\Models\Product;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Create or retrieve "92mm Dome Lid"
        $lidOption = LidOption::firstOrCreate(
            ['name' => '92mm Dome Lid'],
            [
                'image' => 'https://ecommerce-inventory.thegallerygen.com/storage/lid_images/67a6131787f27.png',
                'img_alt' => 'With Lid',
                'img_name' => 'With Lid',
            ]
        );

        // Also ensure "No Lid" or flat lid if needed, but 92mm Dome Lid is the main configured lid option
        $dessertProductIds = [204, 203, 205, 130, 162, 163];

        foreach ($dessertProductIds as $pId) {
            $productExists = Product::find($pId);
            if ($productExists) {
                ProductLidOption::firstOrCreate(
                    [
                        'product_id' => $pId,
                        'lid_option_id' => $lidOption->id,
                    ],
                    [
                        'price' => 1.00,
                    ]
                );
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No destructive reversal needed
    }
};
