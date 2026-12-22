<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Audit\AuditLogBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\AuditLog;
use GuzzleHttp\Promise\PromiseInterface;

final readonly class Audit extends AbstractRest
{
  /** @return PromiseInterface<AuditLog|array|DiscordError> */
  public function getGuildAuditLog(string $guild_id, AuditLogBuilder|array $params = [], int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/audit-logs",
      options: ['query' => is_array($params) ? $params : $params->get()],
      ttl: $ttl,
      part: AuditLog::class
    );
  }
}
