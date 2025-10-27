<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class FixProductImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:product-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix product images by removing default image paths';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fixing product images...');
        
        $products = Product::all();
        $updated = 0;
        
        foreach ($products as $product) {
            if ($product->images && is_array($product->images) && count($product->images) > 0) {
                $firstImage = $product->images[0];
                if ($firstImage === '/images/products/default.jpg') {
                    $product->images = null;
                    $product->save();
                    $updated++;
                    $this->line("Updated product ID {$product->id}: {$product->name}");
                }
            }
        }
        
        $this->info("Updated {$updated} products with null images.");
    }
}
