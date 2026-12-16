<?php

declare(strict_types=1);

for ($i = 0; $i < 400; $i++) {
    clearstatcache();
    file_exists(__DIR__ . '/config/override-' . ($i % 20) . '.php');
}

$socket = stream_socket_client('unix://' . __DIR__ . '/mysqld.sock');
for ($i = 0; $i < 120; $i++) {
    fwrite($socket, random_bytes(32));
    stream_get_contents($socket, 64);
}
echo "done\n";
