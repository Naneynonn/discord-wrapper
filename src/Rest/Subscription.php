<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Subscription\ListSubscriptionsBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{Subscription as PartsSubscription, Token};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Subscription extends AbstractRest
{
  public function listSkuSubscriptions(string $sku_id, ListSubscriptionsBuilder|array $params = [], int $ttl = 0, string|Token|null $access_token = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "skus/{$sku_id}/subscriptions",
      options: [
        'query' => is_array($params) ? $params : $params->get(),
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      ttl: $ttl,
      part: PartsSubscription::class,
      many: true
    );
  }

  public function getSkuSubscription(string $sku_id, string $subscription_id, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "skus/{$sku_id}/subscriptions/{$subscription_id}",
      ttl: $ttl,
      part: PartsSubscription::class
    );
  }
}
