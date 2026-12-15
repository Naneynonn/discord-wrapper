<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Mapping\ArrayMapping;

final class Attachment
{
  public string $id;
  public string $filename;
  public ?string $title = null;
  public ?string $description = null;
  public ?string $content_type = null;
  public int $size;
  public string $url;
  public string $proxy_url;
  public ?int $height = null;
  public ?int $width = null;
  public ?string $placeholder = null;
  public ?int $placeholder_version = null;
  public ?bool $ephemeral = null;
  public ?float $duration_secs = null;
  public ?string $waveform = null;
  public ?int $flags = null;
  public ?Carbon $clip_created_at = null;
  public ?PartialApplication $application = null;

  /** @var User[]|null */
  #[ArrayMapping(User::class)]
  public ?array $clip_participants = null;
}
