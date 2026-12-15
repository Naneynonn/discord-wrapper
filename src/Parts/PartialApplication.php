<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class PartialApplication
{
  public string $id;
  public string $name;
  public ?string $icon = null;
  public ?string $description = null;
  public ?bool $hook = null;
  public ?bool $bot_public = null;
  public ?bool $bot_require_code_grant = null;
  public ?string $verify_key = null;
}
