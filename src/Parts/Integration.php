<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{IntegrationExpireBehavior, Scope};
use Carbon\Carbon;
use DiscordWrapper\Mapping\ArrayMapping;

final class Integration
{
  public string $id;
  public string $name;
  public string $type;
  public bool $enabled;
  public ?bool $syncing = null;
  public ?string $role_id = null;
  public ?bool $enable_emoticons = null;
  public ?IntegrationExpireBehavior $expire_behavior = null;
  public ?int $expire_grace_period = null;
  public ?User $user = null;
  public IntegrationAccount $account;
  public ?Carbon $synced_at = null;
  public ?int $subscriber_count = null;
  public ?bool $revoked = null;
  public ?IntegrationApplication $application = null;

  /** @var list<Scope|string>|null */
  #[ArrayMapping(Scope::class, allowUnknown: true)]
  public ?array $scopes = null;
}
