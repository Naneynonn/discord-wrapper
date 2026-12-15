<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Guild;

use DiscordWrapper\Builder\GetNew;
use InvalidArgumentException;

final class TemplateBuilder
{
  use GetNew;

  private array $data = [];

  public function name(string $name): self
  {
    if (preg_match('/\A.{1,100}\z/us', $name) !== 1) {
      throw new InvalidArgumentException('Invalid name');
    }

    $this->data['name'] = $name;
    return $this;
  }

  public function description(?string $description): self
  {
    if ($description !== null && preg_match('/\A.{0,120}\z/us', $description) !== 1) {
      throw new InvalidArgumentException('Invalid description');
    }

    $this->data['description'] = $description;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }

  public function getForCreate(): array
  {
    if (!isset($this->data['name'])) {
      throw new InvalidArgumentException('Template name is required');
    }
    return $this->data;
  }
}
