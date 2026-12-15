<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Sticker;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class CreateStickerBuilder
{
  use GetNew;
  use StickerOptions;

  private ?array $file = null;

  public function description(string $description): self
  {
    if ($description !== '' && preg_match('/\A.{2,100}\z/us', $description) !== 1) {
      throw new InvalidArgumentException('Sticker description must be empty or contain 2–100 characters');
    }

    $this->data['description'] = $description;
    return $this;
  }

  public function file(string $filename, string $contents): self
  {
    if ($contents === '' || strlen($contents) > 512 * 1024 || preg_match('/[\x00-\x1f\x7f]/', $filename) === 1) {
      throw new InvalidArgumentException('Sticker file must be non-empty and at most 512 KiB');
    }

    $type = match (strtolower(pathinfo($filename, PATHINFO_EXTENSION))) {
      'png' => 'image/png',
      'apng' => 'image/apng',
      'gif' => 'image/gif',
      'json' => 'application/json',
      default => throw new InvalidArgumentException('Sticker file must be PNG, APNG, GIF or Lottie JSON')
    };

    $this->file = [
      'name' => 'file',
      'contents' => $contents,
      'filename' => $filename,
      'headers' => ['Content-Type' => $type]
    ];
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['name'], $this->data['tags'], $this->file)) {
      throw new InvalidArgumentException('Sticker name, tags and file are required');
    }

    return [
      ['name' => 'name', 'contents' => $this->data['name']],
      ['name' => 'description', 'contents' => $this->data['description'] ?? ''],
      ['name' => 'tags', 'contents' => $this->data['tags']],
      $this->file
    ];
  }
}
