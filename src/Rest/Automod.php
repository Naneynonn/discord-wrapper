<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Automod\RuleBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{AutoModerationRule, DiscordError};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Automod extends AbstractRest
{
  /** @return PromiseInterface<list<AutoModerationRule>|array|DiscordError> */
  public function listAutoModerationRulesForGuild(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/auto-moderation/rules",
      ttl: $ttl,
      part: AutoModerationRule::class,
      many: true
    );
  }

  /** @return PromiseInterface<list<AutoModerationRule>|array|DiscordError> */
  public function getAutoModerationRule(string $guild_id, string $rule_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/auto-moderation/rules/{$rule_id}",
      ttl: $ttl,
      part: AutoModerationRule::class
    );
  }

  /** @return PromiseInterface<list<AutoModerationRule>|array|DiscordError> */
  public function createAutoModerationRule(string $guild_id, RuleBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/auto-moderation/rules",
      options: [
        'json' => is_array($params) ? $params : $params->getForCreate(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: AutoModerationRule::class
    );
  }

  /** @return PromiseInterface<list<AutoModerationRule>|array|DiscordError> */
  public function modifyAutoModerationRule(string $guild_id, string $rule_id, RuleBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->getForModify();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/auto-moderation/rules/{$rule_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: AutoModerationRule::class
    );
  }

  /** @return PromiseInterface<list<AutoModerationRule>|array|DiscordError> */
  public function deleteAutoModerationRule(string $guild_id, string $rule_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/auto-moderation/rules/{$rule_id}",
      options: [
        'headers' => Request::withAuditLogReason(reason: $reason)
      ]
    );
  }
}
