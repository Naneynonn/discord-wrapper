<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Soundboard;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\SoundData;

use InvalidArgumentException;

final class CreateSoundboardSoundBuilder
{
  use GetNew;
  use SoundboardOptions;

  public function sound(string $sound, ?SoundData $type = null): self
  {
    if ($type !== null) {
      $data = $sound;
      $sound = 'data:' . $type->value . ';base64,' . base64_encode($data);
    } else {
      if (preg_match('/\Adata:audio\/(?:mpeg|ogg);base64,(.+)\z/s', $sound, $match) !== 1) {
        throw new InvalidArgumentException('Invalid sound data URI');
      }

      $data = base64_decode($match[1], strict: true);
    }

    if ($data === false || $data === '' || strlen($data) > 512 * 1024) {
      throw new InvalidArgumentException('Sound must be non-empty and at most 512 KiB');
    }

    $this->data['sound'] = $sound;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['name'], $this->data['sound'])) {
      throw new InvalidArgumentException('Soundboard name and sound are required');
    }

    return $this->data;
  }
}
