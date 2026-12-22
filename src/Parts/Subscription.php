<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\SubscriptionStatus;

final class Subscription
{
  use ResultTrait;

  public string $id;
  public string $user_id;
  /** @var list<string> */
  public array $sku_ids;
  /** @var list<string> */
  public array $entitlement_ids;
  /** @var list<string>|null */
  public ?array $renewal_sku_ids = null;
  public Carbon $current_period_start;
  public Carbon $current_period_end;
  public SubscriptionStatus $status;
  public ?Carbon $canceled_at = null;
  public ?string $country = null;
}
