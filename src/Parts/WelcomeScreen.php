<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Mapping\ArrayMapping;

final class WelcomeScreen
{
  use ResultTrait;

  public ?string $description;

  /** @var WelcomeScreenChannel[] */
  #[ArrayMapping(WelcomeScreenChannel::class)]
  public array $welcome_channels;
}
