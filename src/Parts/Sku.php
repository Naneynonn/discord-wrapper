<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\SkuType;
use DiscordWrapper\Enums\SkuAccessType;
use DiscordWrapper\Enums\SkuFeature;
use DiscordWrapper\Mapping\ArrayMapping;

final class Sku
{
  public string $id;
  public SkuType $type;
  public string $application_id;
  public string $name;
  public string $slug;
  public int $flags;
  public ?string $dependent_sku_id = null;
  /** @var string[]|null */
  public ?array $manifest_labels = null;
  public ?SkuAccessType $access_type = null;
  /** @var (SkuFeature|int)[]|null */
  #[ArrayMapping(SkuFeature::class, allowUnknown: true)]
  public ?array $features = null;
  public ?Carbon $release_date = null;
  public ?bool $premium = null;
  public ?bool $show_age_gate = null;
}
