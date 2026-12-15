<?php

declare(strict_types=1);

namespace DiscordWrapper\Http;

use InvalidArgumentException;

final class Request
{
  public static function options(?string $token, array $options): array
  {
    $headers = array_change_key_case($options['headers'] ?? []);

    if ($token !== null && !array_key_exists('auth', $options)) {
      $headers['authorization'] ??= 'Bot ' . $token;
    }

    $options['headers'] = $headers;

    return $options;
  }

  public static function withAuditLogReason(?string $reason): array
  {
    return $reason === null || $reason === ''
      ? []
      : ['X-Audit-Log-Reason' => rawurlencode($reason)];
  }

  public static function withBearer(?string $access_token): array
  {
    if ($access_token === '') {
      throw new InvalidArgumentException('Access token must not be empty');
    }

    return $access_token === null ? [] : ['Authorization' => 'Bearer ' . $access_token];
  }
}
