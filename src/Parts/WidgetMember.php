<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\StatusType;

final class WidgetMember
{
  public string $id;
  public string $username;
  public ?string $discriminator = null;
  public ?string $avatar = null;
  public StatusType $status;
  public ?string $avatar_url = null;
  public ?string $channel_id = null;
  public ?bool $deaf = null;
  public ?bool $mute = null;
  public ?bool $self_deaf = null;
  public ?bool $self_mute = null;
  public ?bool $suppress = null;
  public ?WidgetGame $game = null;
}
