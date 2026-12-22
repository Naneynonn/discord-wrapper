<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\{InviteTargetType, InviteType};
use DiscordWrapper\Mapping\ArrayMapping;

final class Invite
{
  use ResultTrait;

  public InviteType $type;
  public string $code;
  public ?PartialGuild $guild = null;
  public ?string $guild_id = null;
  public ?PartialChannel $channel = null;
  public ?User $inviter = null;
  public ?InviteTargetType $target_type = null;
  public ?User $target_user = null;
  public ?PartialApplication $target_application = null;
  public ?int $approximate_presence_count = null;
  public ?int $approximate_member_count = null;
  public ?Carbon $expires_at = null;
  public ?GuildScheduledEvent $guild_scheduled_event = null;
  public ?int $flags = null;
  public ?int $uses = null;
  public ?int $max_uses = null;
  public ?int $max_age = null;
  public ?bool $temporary = null;
  public ?Carbon $created_at = null;
  public ?InviteTargetUsersJob $target_users_job_status = null;

  /** @var PartialRole[]|null */
  #[ArrayMapping(PartialRole::class)]
  public ?array $roles = null;

  // Additional field (not guaranteed by the public API).
  public ?GuildProfile $profile = null;
}
