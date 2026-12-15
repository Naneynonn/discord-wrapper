<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class AddMemberBuilder
{
  use GetNew;

  private array $data = [];

  public function accessToken(string $access_token): self
  {
    if ($access_token === '') {
      throw new InvalidArgumentException('Invalid access_token');
    }

    $this->data['access_token'] = $access_token;
    return $this;
  }

  public function nick(string $nick): self
  {
    $this->data['nick'] = $nick;
    return $this;
  }

  public function roles(string ...$roles): self
  {
    $this->data['roles'] = array_values(array_unique($roles));
    return $this;
  }

  public function mute(bool $mute = true): self
  {
    $this->data['mute'] = $mute;
    return $this;
  }

  public function deaf(bool $deaf = true): self
  {
    $this->data['deaf'] = $deaf;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['access_token'])) {
      throw new InvalidArgumentException('Required parameters are missing');
    }

    return $this->data;
  }
}
