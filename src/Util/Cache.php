<?php

declare(strict_types=1);

namespace DiscordWrapper\Util;

use DiscordWrapper\Parts\DiscordError;

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;

use Predis\Client as RedisClient;

final class Cache
{
  private const int TTL = 3600;
  private const int JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

  public static function get(RedisClient $redis, array $params, bool $asBinary = false): mixed
  {
    $key = self::key(params: $params, asBinary: $asBinary);
    $data = $redis->get($key);

    return self::decode(data: $data, asBinary: $asBinary);
  }

  public static function request(RedisClient $redis, callable $fn, array $params, int $ttl = self::TTL, bool $asBinary = false): PromiseInterface
  {
    if ($ttl <= 0) {
      return $fn();
    }

    $key = self::key(params: $params, asBinary: $asBinary);

    if (($cached = $redis->get($key)) !== null) {
      return Create::promiseFor(
        self::decode(data: $cached, asBinary: $asBinary)
      );
    }

    return $fn()->then(
      static function (mixed $result) use ($redis, $key, $ttl, $asBinary): mixed {
        if (!$result instanceof DiscordError) {
          $redis->set($key, self::encode(data: $result, asBinary: $asBinary), 'EX', $ttl);
        }

        return $result;
      }
    );
  }

  public static function requestOnce(RedisClient $redis, callable $fn, array $params, int $ttl = self::TTL): void
  {
    if ($redis->set('once:' . self::key(params: $params), '1', 'EX', $ttl, 'NX')) {
      $fn();
    }
  }

  public static function del(RedisClient $redis, array $params, bool $asBinary = false): int
  {
    return $redis->del(self::key(params: $params, asBinary: $asBinary));
  }

  private static function key(array $params, bool $asBinary = false): string
  {
    ksort($params);

    $key = hash('xxh128', json_encode($params, self::JSON_FLAGS));

    return $asBinary
      ? 'b1:' . $key
      : $key;
  }

  private static function decode(?string $data, bool $asBinary): mixed
  {
    return match (true) {
      $data === null => null,
      $asBinary => igbinary_unserialize($data),
      str_starts_with($data, 's:') => substr($data, 2),
      default => json_decode(json: $data, associative: true, flags: JSON_THROW_ON_ERROR)
    };
  }

  private static function encode(mixed $data, bool $asBinary): string
  {
    return match (true) {
      $asBinary => igbinary_serialize($data),
      is_string($data) => 's:' . $data,
      default => json_encode($data, self::JSON_FLAGS)
    };
  }
}
