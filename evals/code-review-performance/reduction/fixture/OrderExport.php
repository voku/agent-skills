<?php

declare(strict_types=1);

final class OrderExport
{
    /** Countries with a customs form. Fixed by law, currently five. */
    private const CUSTOMS = ['CH', 'GB', 'NO', 'TR', 'US'];

    public function __construct(private Db $db, private Cache $cache)
    {
    }

    /** @return list<array{sku: string, name: string, customs: bool}> */
    public function rows(int $orderId): array
    {
        $rows = [];
        foreach ($this->db->all('SELECT sku, product_id, country FROM line WHERE order_id = ?', [$orderId]) as $line) {
            $product = $this->db->all('SELECT name FROM product WHERE id = ?', [$line['product_id']])[0];
            $rows[] = [
                'sku' => $line['sku'],
                'name' => $product['name'],
                'customs' => in_array($line['country'], self::CUSTOMS, true),
            ];
        }

        return $rows;
    }

    /** @return array<string, int> */
    public function totals(): array
    {
        return $this->cache->remember('totals', 300, fn (): array => $this->cache->lock('totals.lock')->get(
            fn (): array => array_column($this->db->all('SELECT sku, COUNT(*) AS n FROM line GROUP BY sku', []), 'n', 'sku'),
        ));
    }
}
