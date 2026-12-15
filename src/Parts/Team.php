<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class Team
{
  public ?string $icon;
  public string $id;

  /** @var TeamMember[] */
  #[ArrayMapping(TeamMember::class)]
  public array $members;

  public string $name;
  public string $owner_user_id;
}
