<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class EmbedAuthor
{
  public string $name;
  public ?string $url = null;
  public ?string $icon_url = null;
  public ?string $proxy_icon_url = null;
}
