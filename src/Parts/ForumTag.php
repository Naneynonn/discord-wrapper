<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class ForumTag
{
  public string $id;
  public string $name;
  public bool $moderated;
  public ?string $emoji_id = null;
  public ?string $emoji_name = null;
}
