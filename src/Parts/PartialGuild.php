<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{GuildFeature, NsfwLevel, Permission, VerificationLevel};
use DiscordWrapper\Mapping\ArrayMapping;

final class PartialGuild
{
  use ResultTrait;

  public string $id;
  public string $name;
  public ?string $icon = null;
  public ?string $banner = null;
  public ?string $splash = null;
  public ?string $discovery_splash = null;
  public ?string $description = null;
  public ?VerificationLevel $verification_level = null;
  public ?NsfwLevel $nsfw_level = null;
  public ?string $vanity_url_code = null;
  public ?int $premium_subscription_count = null;
  public ?bool $owner = null;
  public ?string $permissions = null;

  /** @var list<GuildFeature|string> */
  #[ArrayMapping(type: GuildFeature::class, allowUnknown: true)]
  public array $features = [];

  public ?int $approximate_member_count = null;
  public ?int $approximate_presence_count = null;

  public function hasPermission(Permission $permission): bool
  {
    if ($this->owner === true) {
      return true;
    }

    // Current Discord permission bits fit a signed 64-bit integer.
    $permissions = (int) ($this->permissions ?? '0');

    return ($permissions & Permission::ADMINISTRATOR->value) !== 0
      || ($permissions & $permission->value) === $permission->value;
  }
}
