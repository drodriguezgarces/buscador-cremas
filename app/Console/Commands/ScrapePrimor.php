<?php

namespace App\Console\Commands;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Store;
use App\Scrapers\PrimorScraper;
use Illuminate\Console\Command;

class ScrapePrimor extends Command
{
    protected $signature = 'scrape:primor {url}';
    protected $description = 'Scrapea una página de categoría de Primor';

    public function handle(PrimorScraper $scraper): int
    {
        $store = Store::where('name', 'Primor')->firstOrFail();

        $items = $scraper->parseListing($scraper->fetch($this->argument('url')));
        $this->info(count($items).' productos encontrados');

        foreach ($items as $item) {
            $offer = Offer::where('store_id', $store->id)
                ->where('sku', $item->sku)
                ->first();

            if ($offer) {
                $priceChanged = abs((float) $offer->price - $item->price) > 0.001;

                $offer->update([
                    'price' => $item->price,
                    'url' => $item->url,
                    'scraped_at' => now(),
                ]);

                if ($priceChanged) {
                    $offer->history()->create([
                        'price' => $item->price,
                        'recorded_at' => now(),
                    ]);
                }

                continue;
            }

            $product = Product::create([
                'name' => $item->name,
                'brand' => $item->brand,
            ]);

            $product->offers()->create([
                'store_id' => $store->id,
                'sku' => $item->sku,
                'url' => $item->url,
                'price' => $item->price,
                'scraped_at' => now(),
            ]);

             $offer->history()->create([
                'price' => $item->price,
                'recorded_at' => now(),
            ]);
        }

        $this->info('Hecho.');

        return self::SUCCESS;
    }
}