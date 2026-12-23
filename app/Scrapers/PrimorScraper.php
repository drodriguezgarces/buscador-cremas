<?php

namespace App\Scrapers;

use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

class PrimorScraper
{
    public function fetch(string $url): string
    {
        return Http::withHeaders([
                'User-Agent' => config('services.scraper.user_agent'),
            ])
            ->timeout(20)
            ->retry(2, 1000)
            ->get($url)
            ->throw()
            ->body();
    }

    /** @return ProductData[] */
    public function parseListing(string $html): array
    {
        $products = [];

        (new Crawler($html))->filter('a.product-item-photo')->each(
            function (Crawler $a) use (&$products) {
                $url = $a->attr('href');
                $onclick = $a->attr('onclick') ?? '';

                // El id numérico del final de la URL, p. ej. ...-129436.html
                if (! $url || ! preg_match('/-(\d+)\.html$/', $url, $idMatch)) {
                    return;
                }

                // JSON del dataLayer dentro del onclick
                if (! preg_match('/\{"event":"select_item".*\}/s', $onclick, $m)) {
                    return;
                }

                $item = json_decode($m[0], true)['ecommerce']['items'][0] ?? null;

                if (! $item || ! isset($item['price'], $item['item_name'])) {
                    return;
                }

                $sku = $idMatch[1];

                $products[$sku] = new ProductData(
                    sku: $sku,
                    name: trim($item['item_name']),
                    brand: $item['item_brand'] ?? null,
                    price: (float) $item['price'],
                    url: $url,
                );
            }
        );

        return array_values($products);
    }

    private function attributeNumber(Crawler $crawler, string $attribute): ?int
    {
        $cell = $crawler->filter("#product-attribute-{$attribute} td.product-attribute-value");

        if ($cell->count() && preg_match('/\d+(?:[.,]\d+)?/', $cell->text(), $m)) {
            return (int) round((float) str_replace(',', '.', $m[0]));
        }

        return null;
    }

    /** @return array{volume_ml: ?int, weight_g: ?int, ean: ?string} */
    public function parseDetail(string $html): array
    {
        $crawler = new Crawler($html);

        $ean = null;
        foreach ($crawler->filter('script[type="application/ld+json"]') as $node) {
            $data = json_decode($node->textContent, true);

            if (is_array($data) && ! empty($data['gs1:gtin'])) {
                $ean = (string) $data['gs1:gtin'];
                break;
            }
        }

        return [
            'volume_ml' => $this->attributeNumber($crawler, 'volumen'),
            'weight_g'  => $this->attributeNumber($crawler, 'volumen_gr'),
            'ean'       => $ean,
        ];
    }
}