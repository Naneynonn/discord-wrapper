<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Webhook;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\ImageData;
use DiscordWrapper\Util\Image;

use InvalidArgumentException;

final class WebhookBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A.{1,80}\z/us', $name) !== 1 || stripos($name, 'clyde') !== false || stripos($name, 'discord') !== false) {
      throw new InvalidArgumentException('Invalid webhook name');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function avatar(?string $image, ?ImageData $type = null): self
  {
    $this->data['avatar'] = $image !== null && $type !== null ? Image::encode(data: $image, type: $type) : $image;
    return $this;
  }

  public function channelId(string $channel_id): self
  {
    $this->data['channel_id'] = $channel_id;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['name'])) {
      throw new InvalidArgumentException('Webhook name is required');
    }

    return $this->getForToken();
  }

  public function getForModify(): array
  {
    return $this->data;
  }

  public function getForToken(): array
  {
    return array_diff_key($this->data, ['channel_id' => true]);
  }
}
