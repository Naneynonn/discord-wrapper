<?php

declare(strict_types=1);

namespace DiscordWrapper\Http;

use DiscordWrapper\Parts\DiscordError;

use Psr\Http\Message\ResponseInterface;
use RuntimeException;

final class Response
{
  public static function decode(ResponseInterface $response): array|string|DiscordError
  {
    $status = $response->getStatusCode();

    if ($status === 204) {
      return [];
    }

    $body = (string) $response->getBody();
    $isJson = self::isJson(response: $response);

    if ($status >= 400 && $status < 500 && $isJson) {
      return self::error(status: $status, data: self::json(body: $body));
    }

    if ($status < 200 || $status >= 300) {
      throw new RuntimeException("Unexpected HTTP status: {$status}");
    }

    return $isJson ? self::json(body: $body) : $body;
  }

  private static function error(int $status, array $data): DiscordError
  {
    $message = $data['message'] ?? $data['error_description'] ?? $data['error'] ?? null;

    if (!is_string($message)) {
      throw new RuntimeException("Unexpected error response: {$status}");
    }

    return new DiscordError(
      status: $status,
      code: $data['code'] ?? 0,
      message: $message,
      errors: $data['errors'] ?? [],
      raw: $data
    );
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
