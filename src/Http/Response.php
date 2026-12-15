<?php

declare(strict_types=1);

namespace DiscordWrapper\Http;

use Psr\Http\Message\ResponseInterface;

use RuntimeException;

final class Response
{
  public static function decode(ResponseInterface $response): array|string
  {
    self::validate(response: $response);

    $body = (string) $response->getBody();

    if ($response->getStatusCode() === 204) {
      return [];
    }

    return self::isJson(response: $response)
      ? self::json(body: $body)
      : $body;
  }

  private static function validate(ResponseInterface $response): void
  {
    $status = $response->getStatusCode();

    if ($status < 200 || $status >= 300) {
      throw new RuntimeException("Unexpected HTTP status: {$status}");
    }
  }

  private static function isJson(ResponseInterface $response): bool
  {
    $type = strtolower(trim(explode(';', $response->getHeaderLine('Content-Type'), 2)[0]));

    return $type === 'application/json' || str_ends_with($type, '+json');
  }

  private static function json(string $body): array
  {
    if ($body === '') {
      return [];
    }

    $data = json_decode(json: $body, associative: true, flags: JSON_THROW_ON_ERROR);

    if (!is_array($data)) {
      throw new RuntimeException('Expected a JSON object or array');
    }

    return $data;
  }
}
