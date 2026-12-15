<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class PartialGuildMember
{
  public ?User $user = null;
  public ?string $nick = null;
  public ?string $avatar = null;
  public ?string $banner = null;
  public ?string $bio = null;
  public ?Carbon $joined_at = null;
  public ?Carbon $premium_since = null;
  public ?bool $deaf = null;
  public ?bool $mute = null;
  public ?int $flags = null;
  public ?bool $pending = null;
  public ?string $permissions = null;
  public ?Carbon $communication_disabled_until = null;
  public ?AvatarDecorationData $avatar_decoration_data = null;
  public ?Collectibles $collectibles = null;
  public ?array $roles = null;
}
