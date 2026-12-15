<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Stage;

use DiscordWrapper\Enums\PrivacyLevel;

use InvalidArgumentException;

trait StageOptions
{
  private array $data = [];

  public function topic(string $topic): static
  {
    if (preg_match('/\A.{1,120}\z/us', $topic) !== 1) {
      throw new InvalidArgumentException('Stage topic must contain 1–120 characters');
    }

    $this->data['topic'] = $topic;
    return $this;
  }

  public function privacyLevel(PrivacyLevel $privacy_level): static
  {
    $this->data['privacy_level'] = $privacy_level->value;
    return $this;
  }
}
