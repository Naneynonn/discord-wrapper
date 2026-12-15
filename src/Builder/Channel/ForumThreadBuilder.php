<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Builder\MessageBuilder;

use InvalidArgumentException;

final class ForumThreadBuilder
{
  use GetNew;
  use ThreadOptions;

  private array $files = [];

  public function appliedTags(string ...$ids): self
  {
    $ids = array_values(array_unique($ids));
    if (count($ids) > 5) {
      throw new InvalidArgumentException('Too many applied_tags');
    }
    $this->data['applied_tags'] = $ids;
    return $this;
  }

  public function message(MessageBuilder|array $message): self
  {
    $this->data['message'] = is_array($message) ? $message : $message->toArray();
    return $this;
  }

  public function file(string $filename, string $contents): self
  {
    if (count($this->files) >= 10) {
      throw new InvalidArgumentException('At most 10 files are allowed');
    }

    $this->files[] = ['name' => 'files[' . count($this->files) . ']', 'contents' => $contents, 'filename' => $filename];
    return $this;
  }

  public function hasFiles(): bool
  {
    return $this->files !== [];
  }

  public function getMultipart(): array
  {
    return [
      ['name' => 'payload_json', 'contents' => json_encode($this->payload(), JSON_THROW_ON_ERROR)],
      ...$this->files
    ];
  }

  private function payload(): array
  {
    $this->requireName();
    $data = $this->data;
    $message = $data['message'] ?? [];

    if (!$this->hasFiles() && !array_any(['content', 'embeds', 'sticker_ids', 'components'], static fn(string $key): bool => isset($message[$key]) && $message[$key] !== '' && $message[$key] !== [])) {
      throw new InvalidArgumentException('Forum threads require an initial message');
    }

    $data['message'] = $message ?: new \stdClass();
    return $data;
  }

  public function get(): array
  {
    if ($this->hasFiles()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading files');
    }

    return $this->payload();
  }
}
