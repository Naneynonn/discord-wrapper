<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Channel;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\InviteTargetType;

use InvalidArgumentException;

final class InviteBuilder
{
  use GetNew;

  private array $data = [];
  private ?string $csv = null;

  public function maxAge(int $max_age): self
  {
    if ($max_age < 0 || $max_age > 604800) {
      throw new InvalidArgumentException('Invalid max_age');
    }

    $this->data['max_age'] = $max_age;
    return $this;
  }

  public function maxUses(int $max_uses): self
  {
    if ($max_uses < 0 || $max_uses > 100) {
      throw new InvalidArgumentException('Invalid max_uses');
    }

    $this->data['max_uses'] = $max_uses;
    return $this;
  }

  public function temporary(bool $temporary = true): self
  {
    $this->data['temporary'] = $temporary;
    return $this;
  }

  public function unique(bool $unique = true): self
  {
    $this->data['unique'] = $unique;
    return $this;
  }

  public function targetType(InviteTargetType $target_type): self
  {
    $this->data['target_type'] = $target_type->value;
    return $this;
  }

  public function targetUserId(string $target_user_id): self
  {
    $this->data['target_user_id'] = $target_user_id;
    return $this;
  }

  public function targetApplicationId(string $target_application_id): self
  {
    $this->data['target_application_id'] = $target_application_id;
    return $this;
  }

  public function targetUserIds(string ...$ids): self
  {
    $ids = array_values(array_unique($ids));
    if (count($ids) > 1000) {
      throw new InvalidArgumentException('Too many target_user_ids');
    }
    $this->data['target_user_ids'] = $ids;
    return $this;
  }

  public function roleIds(string ...$ids): self
  {
    $ids = array_values(array_unique($ids));
    $this->data['role_ids'] = $ids;
    return $this;
  }

  public function targetUsersFile(string $csv): self
  {
    $this->csv = $csv;
    return $this;
  }

  public function hasFile(): bool
  {
    return $this->csv !== null;
  }

  public function getMultipart(): array
  {
    $data = $this->payload();
    $parts = [['name' => 'payload_json', 'contents' => json_encode($data ?: new \stdClass(), JSON_THROW_ON_ERROR)]];

    if ($this->csv !== null) {
      $parts[] = ['name' => 'target_users_file', 'contents' => $this->csv, 'filename' => 'users.csv', 'headers' => ['Content-Type' => 'text/csv']];
    }

    return $parts;
  }

  private function payload(): array
  {
    if ($this->csv !== null && array_key_exists('target_user_ids', $this->data)) {
      throw new InvalidArgumentException('Target user IDs and CSV are mutually exclusive');
    }

    $type = $this->data['target_type'] ?? null;
    if (($type === InviteTargetType::STREAM->value && !isset($this->data['target_user_id']))
      || ($type === InviteTargetType::EMBEDDED_APPLICATION->value && !isset($this->data['target_application_id']))) {
      throw new InvalidArgumentException('The invite target ID is required');
    }

    return $this->data;
  }

  public function get(): array
  {
    if ($this->hasFile()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading a CSV');
    }

    return $this->payload();
  }
}
