<?php

namespace App\Models;

use Predis\Client;

class CoasterModel
{
    private Client $redis;
    private string $prefix;

    public function __construct()
    {
        $this->redis = new Client([
            'host' => $_ENV['REDIS_HOST'] ?? 'localhost',
            'port' => $_ENV['REDIS_PORT'] ?? 6379,
            'database' => $_ENV['REDIS_DB'] ?? 0,
        ]);
        
        $this->prefix = $_ENV['CI_ENVIRONMENT'] === 'production' ? 'prod:' : 'dev:';
    }

    public function create(array $data): array
    {
        $id = uniqid('coaster_');
        $coaster = [
            'id' => $id,
            'liczba_personelu' => $data['liczba_personelu'],
            'liczba_klientow' => $data['liczba_klientow'],
            'dl_trasy' => $data['dl_trasy'],
            'godziny_od' => $data['godziny_od'],
            'godziny_do' => $data['godziny_do'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->redis->hset($this->prefix . 'coasters', $id, json_encode($coaster));
        return $coaster;
    }

    public function update(string $id, array $data): ?array
    {
        $coaster = $this->find($id);
        if (!$coaster) {
            return null;
        }

        $coaster['liczba_personelu'] = $data['liczba_personelu'];
        $coaster['liczba_klientow'] = $data['liczba_klientow'];
        $coaster['godziny_od'] = $data['godziny_od'];
        $coaster['godziny_do'] = $data['godziny_do'];
        $coaster['updated_at'] = date('Y-m-d H:i:s');

        $this->redis->hset($this->prefix . 'coasters', $id, json_encode($coaster));
        return $coaster;
    }

    public function find(string $id): ?array
    {
        $data = $this->redis->hget($this->prefix . 'coasters', $id);
        return $data ? json_decode($data, true) : null;
    }

    public function getAll(): array
    {
        $coasters = $this->redis->hgetall($this->prefix . 'coasters');
        $result = [];
        
        foreach ($coasters as $id => $data) {
            $result[$id] = json_decode($data, true);
        }
        
        return $result;
    }

    public function delete(string $id): bool
    {
        return (bool) $this->redis->hdel($this->prefix . 'coasters', $id);
    }
} 