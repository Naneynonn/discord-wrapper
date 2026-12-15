<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ChannelType;

use InvalidArgumentException;

final class ThreadWithoutMessageBuilder
{
  use GetNew;
  use ThreadOptions;

  public function type(ChannelType $type): self
  {
    if (!in_array($type, [ChannelType::PUBLIC_THREAD, ChannelType::PRIVATE_THREAD, ChannelType::ANNOUNCEMENT_THREAD], true)) {
      throw new InvalidArgumentException('Expected a thread channel type');
    }

    $this->data['type'] = $type->value;
    return $this;
  }

  public function invitable(bool $invitable = true): self
  {
    $this->data['invitable'] = $invitable;
    return $this;
  }

  public function get(): array
  {
    $this->requireName();

    if (isset($this->data['invitable'], $this->data['type']) && $this->data['type'] !== ChannelType::PRIVATE_THREAD->value) {
      throw new InvalidArgumentException('Only private threads support invitable');
    }

    return $this->data;
  }
}
