<?php

declare(strict_types=1);

/** In-memory SQLite connection that counts queries. */
final class Db
{
    public int $queries = 0;
    public PDO $pdo;

    public function __construct()
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec('CREATE TABLE product (id INTEGER PRIMARY KEY, name TEXT)');
        $this->pdo->exec('CREATE TABLE line (order_id INT, sku TEXT, product_id INT, country TEXT)');
    }

    public function all(string $sql, array $params): array
    {
        $this->queries++;
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}

final class Cache
{
    private array $items = [];
    public array $locks = [];

    public function remember(string $key, int $ttl, callable $build): mixed
    {
        return $this->items[$key] ??= $build();
    }

    public function lock(string $name): Lock
    {
        return new Lock($this, $name);
    }
}

final class Lock
{
    public function __construct(private Cache $cache, private string $name)
    {
    }

    /** Runs the callback if the lock is free, otherwise returns false at once. */
    public function get(callable $callback): mixed
    {
        if (isset($this->cache->locks[$this->name])) {
            return false;
        }
        $this->cache->locks[$this->name] = true;
        try {
            return $callback();
        } finally {
            unset($this->cache->locks[$this->name]);
        }
    }
}
