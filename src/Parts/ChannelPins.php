<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class ChannelPins
{
  public bool $has_more;

  /** @var MessagePin[] */
  #[ArrayMapping(MessagePin::class)]
  public array $items;
}
