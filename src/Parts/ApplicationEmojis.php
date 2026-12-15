<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class ApplicationEmojis
{
  /** @var list<Emoji> */
  #[ArrayMapping(Emoji::class)]
  public array $items;
}
