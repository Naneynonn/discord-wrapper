<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Message;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\PollLayoutType;

use InvalidArgumentException;

final class PollBuilder
{
  use GetNew;

  private array $data = [];

  public function question(string $text): self
  {
    if (preg_match('/\A.{1,300}\z/us', $text) !== 1) {
      throw new InvalidArgumentException('Invalid poll question');
    }
    $this->data['question'] = ['text' => $text];
    return $this;
  }

  public function addAnswer(string $text, ?string $emoji_id = null, ?string $emoji_name = null): self
  {
    if (preg_match('/\A.{1,55}\z/us', $text) !== 1 || count($this->data['answers'] ?? []) >= 10) {
      throw new InvalidArgumentException('Invalid poll answer or too many answers');
    }
    if ($emoji_id !== null && $emoji_name !== null) {
      throw new InvalidArgumentException('Use either an emoji ID or a name');
    }
    $media = ['text' => $text];
    if ($emoji_id !== null) {
      $media['emoji'] = ['id' => $emoji_id];
    } elseif ($emoji_name !== null) {
      $media['emoji'] = ['name' => $emoji_name];
    }
    $this->data['answers'][] = ['poll_media' => $media];
    return $this;
  }

  public function duration(int $duration): self
  {
    if ($duration < 1 || $duration > 768) {
      throw new InvalidArgumentException('Poll duration must be between 1 and 768 hours');
    }

    $this->data['duration'] = $duration;
    return $this;
  }

  public function allowMultiselect(bool $allow_multiselect = true): self
  {
    $this->data['allow_multiselect'] = $allow_multiselect;
    return $this;
  }

  public function layoutType(PollLayoutType $layout_type): self
  {
    $this->data['layout_type'] = $layout_type->value;
    return $this;
  }


  public function get(): array
  {
    if (!isset($this->data['question']) || count($this->data['answers'] ?? []) < 2) {
      throw new InvalidArgumentException('A poll needs a question and at least two answers');
    }

    return $this->data;
  }
}
