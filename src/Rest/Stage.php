<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Stage\{CreateStageInstanceBuilder, ModifyStageInstanceBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\StageInstance;

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Stage extends AbstractRest
{
  public function createStageInstance(CreateStageInstanceBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: 'stage-instances',
      options: [
        'json' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: StageInstance::class
    );
  }

  public function getStageInstance(string $channel_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "stage-instances/{$channel_id}",
      ttl: $ttl,
      part: StageInstance::class
    );
  }

  public function modifyStageInstance(string $channel_id, ModifyStageInstanceBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "stage-instances/{$channel_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: StageInstance::class
    );
  }

  public function deleteStageInstance(string $channel_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "stage-instances/{$channel_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }
}
