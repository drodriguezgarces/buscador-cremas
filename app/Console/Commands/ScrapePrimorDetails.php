<?php

namespace App\Console\Commands;

use App\Models\Offer;
use App\Models\Store;
use App\Scrapers\PrimorScraper;
use Illuminate\Console\Command;

class ScrapePrimorDetails extends Command
{
    protected $signature = 'scrape:primor-details {--limit=50}';
    protected $description = 'Lee las fichas de Primor para rellenar el volumen';

    public function handle(PrimorScraper $scraper): int
    {
        $store = Store::where('name', 'Primor')->firstOrFail();

        $offers = Offer::with('product')
            ->where('store_id', $store->id)
            ->whereHas('product', fn ($q) => $q
            ->where(fn ($q) => $q->whereNull('volume_ml')->whereNull('weight_g'))
            ->orWhereNull('ean'))
            ->limit((int) $this->option('limit'))
            ->get();

        $this->info($offers->count().' fichas por procesar');

        foreach ($offers as $offer) {
            try {
                $detail = $scraper->parseDetail($scraper->fetch($offer->url));
            } catch (\Throwable $e) {
                $this->warn("Error en {$offer->url}: {$e->getMessage()}");
                continue;
            }

            $data = array_filter($detail);   // quita los null

            if ($data) {
                $offer->product->update($data);
                $this->line("{$offer->product->name}: ".json_encode($data));
            } else {
                $this->warn("Sin datos: {$offer->url}");
            }

            sleep(2);
        }

        return self::SUCCESS;
    }
}