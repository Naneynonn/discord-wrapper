<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{UserFlag, UserPremiumType};

final class PartialUser
{
  public string $id;
  public ?string $username = null;
  public ?string $discriminator = null;
  public ?string $global_name = null;
  public ?string $avatar = null;
  public ?bool $bot = null;
  public ?bool $system = null;
  public ?bool $mfa_enabled = null;
  public ?string $banner = null;
  public ?int $accent_color = null;
  public ?string $locale = null;
  public ?bool $verified = null;
  public ?string $email = null;
  public ?int $flags = null;
  public ?UserPremiumType $premium_type = null;
  public ?int $public_flags = null;
  public ?AvatarDecorationData $avatar_decoration_data = null;
  public ?Collectibles $collectibles = null;
  public ?PrimaryGuild $primary_guild = null;
  public ?PartialGuildMember $member = null;

  public function hasFlag(UserFlag $flag): bool
  {
    return (($this->flags ?? $this->public_flags ?? 0) & $flag->value) === $flag->value;
  }
}
