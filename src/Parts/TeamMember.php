<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\{MembershipState, TeamMemberRole};

final class TeamMember
{
  public MembershipState $membership_state;
  public string $team_id;
  public PartialUser $user;
  public ?TeamMemberRole $role = null;
  /** @var string[]|null */
  public ?array $permissions = null;
}
