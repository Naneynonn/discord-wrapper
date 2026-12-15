<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Apps;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\DynamicFieldType;

use InvalidArgumentException;

final class IdentityProfileBuilder
{
  use GetNew;

  private array $data = [];

  public function username(string $username): self
  {
    self::validateText($username, 1024);
    $this->data['username'] = $username;
    return $this;
  }

  public function season(string $value): self
  {
    self::validateText($value, 100);
    $this->data['data']['primary']['season'] = $value;
    return $this;
  }

  public function rankName(string $value): self
  {
    self::validateText($value, 100);
    $this->data['data']['primary']['rank_name'] = $value;
    return $this;
  }

  public function rankImage(string $url): self
  {
    $this->data['data']['primary']['rank_image'] = ['url' => $url];
    return $this;
  }

  public function highestRank(string $value): self
  {
    self::validateText($value, 100);
    $this->data['data']['primary']['highest_rank'] = $value;
    return $this;
  }

  public function highestRankImage(string $url): self
  {
    $this->data['data']['primary']['highest_rank_image'] = ['url' => $url];
    return $this;
  }

  public function featuredPlayedCharacter(string $value): self
  {
    self::validateText($value, 100);
    $this->data['data']['primary']['featured_played_character'] = $value;
    return $this;
  }

  public function featuredPlayedCharacterImage(string $url): self
  {
    $this->data['data']['primary']['featured_played_character_image'] = ['url' => $url];
    return $this;
  }

  public function playtimeHours(float $value): self
  {
    $this->data['data']['primary']['playtime_hours'] = $value;
    return $this;
  }

  public function totalWins(int $value): self
  {
    $this->data['data']['primary']['total_wins'] = $value;
    return $this;
  }

  public function currentPeriodWins(int $value): self
  {
    $this->data['data']['primary']['current_period_wins'] = $value;
    return $this;
  }

  public function totalGames(int $value): self
  {
    $this->data['data']['primary']['total_games'] = $value;
    return $this;
  }

  public function currentPeriodGames(int $value): self
  {
    $this->data['data']['primary']['current_period_games'] = $value;
    return $this;
  }

  public function totalKills(int $value): self
  {
    $this->data['data']['primary']['total_kills'] = $value;
    return $this;
  }

  public function currentPeriodKills(int $value): self
  {
    $this->data['data']['primary']['current_period_kills'] = $value;
    return $this;
  }

  public function totalAssists(int $value): self
  {
    $this->data['data']['primary']['total_assists'] = $value;
    return $this;
  }

  public function currentPeriodAssists(int $value): self
  {
    $this->data['data']['primary']['current_period_assists'] = $value;
    return $this;
  }

  public function totalDeaths(int $value): self
  {
    $this->data['data']['primary']['total_deaths'] = $value;
    return $this;
  }

  public function currentPeriodDeaths(int $value): self
  {
    $this->data['data']['primary']['current_period_deaths'] = $value;
    return $this;
  }

  public function addString(string $name, string $value): self
  {
    self::validateText($value, 256);
    return $this->add(DynamicFieldType::STRING, $name, $value);
  }

  public function addNumber(string $name, int|float $value): self
  {
    return $this->add(DynamicFieldType::NUMBER, $name, $value);
  }

  public function addMedia(string $name, string $url): self
  {
    return $this->add(DynamicFieldType::MEDIA, $name, ['url' => $url]);
  }

  public function clearData(): self
  {
    $this->data['data'] = [];
    return $this;
  }

  public function get(): array
  {
    $data = $this->data;

    if (isset($data['data'])) {
      $data['data'] = (object) $data['data'];

      if (strlen(json_encode($data['data'], JSON_THROW_ON_ERROR)) > 10 * 1024) {
        throw new InvalidArgumentException('Profile data exceeds 10 KB');
      }
    }

    return $data;
  }

  private function add(DynamicFieldType $type, string $name, string|int|float|array $value): self
  {
    self::validateText($name, 100);
    $fields = $this->data['data']['dynamic'] ?? [];

    if (count($fields) >= 30) {
      throw new InvalidArgumentException('Expected at most 30 dynamic fields');
    }

    $this->data['data']['dynamic'][] = ['type' => $type->value, 'name' => $name, 'value' => $value];
    return $this;
  }

  private static function validateText(string $text, int $max): void
  {
    if (preg_match('/\A.{0,' . $max . '}\z/us', $text) !== 1) {
      throw new InvalidArgumentException("Profile text exceeds {$max} characters or is not valid UTF-8");
    }
  }
}
