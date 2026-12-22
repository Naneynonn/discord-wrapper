<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;

final class VoiceState
{
  use ResultTrait;

  public ?string $guild_id = null;
  public ?string $channel_id;
  public ?string $lobby_id = null;
  public string $user_id;
  public ?GuildMember $member = null;
  public string $session_id;
  public ?Carbon $connected_at = null;
  public bool $deaf;
  public bool $mute;
  public bool $self_deaf;
  public bool $self_mute;
  public ?bool $self_stream = null;
  public ?bool $self_video = null;
  public bool $suppress;
  public ?Carbon $request_to_speak_timestamp;
  public ?bool $discoverable = null;
  public ?float $user_volume = null;
}
