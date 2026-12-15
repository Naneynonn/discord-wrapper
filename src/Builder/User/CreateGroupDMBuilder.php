<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\User;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class CreateGroupDMBuilder
{
  use GetNew;

  private array $data = [];

  public function accessTokens(string ...$access_tokens): self
  {
    if ($access_tokens === [] || in_array('', $access_tokens, true)) {
      throw new InvalidArgumentException('Non-empty OAuth access tokens are required');
    }

    $this->data['access_tokens'] = array_values(array_unique($access_tokens));
    return $this;
  }

  public function nick(string $user_id, string $nick): self
  {
    if (!ctype_digit($user_id) || preg_match('/\A.{1,32}\z/us', $nick) !== 1) {
      throw new InvalidArgumentException('Invalid user ID or nickname');
    }

    $this->data['nicks'][$user_id] = $nick;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['access_tokens'])) {
      throw new InvalidArgumentException('OAuth access tokens are required');
    }

    return [
      'access_tokens' => $this->data['access_tokens'],
      'nicks' => (object) ($this->data['nicks'] ?? [])
    ];
  }
}
