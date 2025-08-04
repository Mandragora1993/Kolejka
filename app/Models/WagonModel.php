<?php

namespace App\Models;

use Predis\Client;

class WagonModel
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

    public function create(string $coasterId, array $data): array
    {
        $id = uniqid('wagon_');
        $wagon = [
            'id' => $id,
            'coaster_id' => $coasterId,
            'ilosc_miejsc' => $data['ilosc_miejsc'],
            'predkosc_wagonu' => $data['predkosc_wagonu'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->redis->hset($this->prefix . 'wagons', $id, json_encode($wagon));
        $this->redis->sadd($this->prefix . 'coaster_wagons:' . $coasterId, $id);
        
        return $wagon;
    }

    public function find(string $id): ?array
    {
        $data = $this->redis->hget($this->prefix . 'wagons', $id);
        return $data ? json_decode($data, true) : null;
    }

    public function getByCoaster(string $coasterId): array
    {
        $wagonIds = $this->redis->smembers($this->prefix . 'coaster_wagons:' . $coasterId);
        $wagons = [];
        
        foreach ($wagonIds as $wagonId) {
            $wagon = $this->find($wagonId);
            if ($wagon) {
                $wagons[] = $wagon;
            }
        }
        
        return $wagons;
    }

    public function delete(string $id): bool
    {
        $wagon = $this->find($id);
        if (!$wagon) {
            return false;
        }

        $this->redis->hdel($this->prefix . 'wagons', $id);
        $this->redis->srem($this->prefix . 'coaster_wagons:' . $wagon['coaster_id'], $id);
        
        return true;
    }

    public function getAll(): array
    {
        $wagons = $this->redis->hgetall($this->prefix . 'wagons');
        $result = [];
        
        foreach ($wagons as $id => $data) {
            $result[$id] = json_decode($data, true);
        }
        
        return $result;
    }
} 