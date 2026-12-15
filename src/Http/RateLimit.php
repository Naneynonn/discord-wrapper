<?php

declare(strict_types=1);

namespace DiscordWrapper\Http;

use GuzzleHttp\Middleware;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class RateLimit
{
  private const int MAX_RETRIES = 1;
  private const float MAX_RETRY_AFTER = 2.0;

  public static function retry(): callable
  {
    return Middleware::retry(
      decider: static function (int $retries, RequestInterface $request, ?ResponseInterface $response): bool {
        if ($retries >= self::MAX_RETRIES || $response?->getStatusCode() !== 429) {
          return false;
        }

        $delay = $response->getHeaderLine('Retry-After');

        return is_numeric($delay) && $delay >= 0 && $delay <= self::MAX_RETRY_AFTER;
      },
      delay: static fn(int $retries, ResponseInterface $response): int => (int) ceil((float) $response->getHeaderLine('Retry-After') * 1000)
    );
  }
}
