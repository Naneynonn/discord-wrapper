<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\EntitlementType;

final class Entitlement
{
  use ResultTrait;

  public string $id;
  public string $sku_id;
  public string $application_id;
  public ?string $user_id = null;
  public EntitlementType $type;
  public bool $deleted;
  public ?Carbon $starts_at = null;
  public ?Carbon $ends_at = null;
  public ?string $guild_id = null;
  public ?bool $consumed = null;
  public ?string $subscription_id = null;
  public ?string $promotion_id = null;
  public ?int $gift_code_flags = null;
}
