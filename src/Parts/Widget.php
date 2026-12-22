<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class Widget
{
  use ResultTrait;

  public string $id;
  public string $name;
  public ?string $instant_invite;
  public int $presence_count;

  /** @var WidgetChannel[] */
  #[ArrayMapping(WidgetChannel::class)]
  public array $channels;

  /** @var WidgetMember[] */
  #[ArrayMapping(WidgetMember::class)]
  public array $members;
}
