<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\WebhookType;

final class Webhook
{
  use ResultTrait;

  public string $id;
  public WebhookType $type;
  public ?string $guild_id = null;
  public ?string $channel_id;
  public ?User $user = null;
  public ?string $name;
  public ?string $avatar;
  public ?string $token = null;
  public ?string $application_id;
  public ?PartialGuild $source_guild = null;
  public ?PartialChannel $source_channel = null;
  public ?string $url = null;
}
