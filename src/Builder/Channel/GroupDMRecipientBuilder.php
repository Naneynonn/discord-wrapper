<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class GroupDMRecipientBuilder
{
  use GetNew;

  private array $data = [];

  public function accessToken(string $access_token): self
  {
    $this->data['access_token'] = $access_token;
    return $this;
  }

  public function nick(string $nick): self
  {
    $this->data['nick'] = $nick;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['access_token'], $this->data['nick']) || $this->data['access_token'] === '') {
      throw new InvalidArgumentException('Access token and nickname are required');
    }

    return $this->data;
  }
}
