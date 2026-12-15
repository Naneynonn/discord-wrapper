<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Sku\ListSkusBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\Sku as PartsSku;

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Sku extends AbstractRest
{
  public function listSkus(string $application_id, ListSkusBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "applications/{$application_id}/skus",
      options: $params === [] ? [] : ['query' => $params],
      ttl: $ttl,
      part: PartsSku::class,
      many: true
    );
  }
}
