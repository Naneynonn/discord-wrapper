<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Entitlement;

use DiscordWrapper\Builder\GetNew;
use DiscordWrapper\Enums\EntitlementOwnerType;

use InvalidArgumentException;

final class CreateTestEntitlementBuilder
{
  use GetNew;

  private array $data = [];

  public function skuId(string $sku_id): self
  {
    $this->data['sku_id'] = $sku_id;
    return $this;
  }

  public function ownerId(string $owner_id): self
  {
    $this->data['owner_id'] = $owner_id;
    return $this;
  }

  public function ownerType(EntitlementOwnerType $owner_type): self
  {
    $this->data['owner_type'] = $owner_type->value;
    return $this;
  }

  public function get(): array
  {
    if (!isset($this->data['sku_id'], $this->data['owner_id'], $this->data['owner_type'])) {
      throw new InvalidArgumentException('SKU ID, owner ID and owner type are required');
    }

    return $this->data;
  }
}
