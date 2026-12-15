<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder\Sku;

use DiscordWrapper\Builder\GetNew;

use InvalidArgumentException;

final class ListSkusBuilder
{
  use GetNew;

  private array $data = [];

  // Additional parameters (not guaranteed by the public API).
  public function countryCode(string $country_code): self
  {
    if (!preg_match('/\A[A-Za-z]{2}\z/', $country_code)) {
      throw new InvalidArgumentException('Invalid country code');
    }

    $this->data['country_code'] = strtoupper($country_code);
    return $this;
  }

  public function localize(bool $localize = true): self
  {
    $this->data['localize'] = $localize;
    return $this;
  }

  public function withBundledSkus(bool $with_bundled_skus = true): self
  {
    $this->data['with_bundled_skus'] = $with_bundled_skus;
    return $this;
  }

  public function get(): array
  {
    return $this->data;
  }
}
