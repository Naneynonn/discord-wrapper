<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;

final class CurrentMemberBuilder
{
  use GetNew;

  private array $data = [];

  public function nick(?string $nick): self
  {
    $this->data['nick'] = $nick;
    return $this;
  }

  public function banner(?string $image, ?ImageData $type = null): self
  {
    $this->data['banner'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function avatar(?string $image, ?ImageData $type = null): self
  {
    $this->data['avatar'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function bio(?string $bio): self
  {
    $this->data['bio'] = $bio;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
