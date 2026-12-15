<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\EmbedType;
use DiscordWrapper\Mapping\ArrayMapping;

final class Embed
{
  public ?string $title = null;
  public ?EmbedType $type = null;
  public ?string $description = null;
  public ?string $url = null;
  public ?Carbon $timestamp = null;
  public ?int $color = null;
  public ?EmbedFooter $footer = null;
  public ?EmbedImage $image = null;
  public ?EmbedImage $thumbnail = null;
  public ?EmbedVideo $video = null;
  public ?EmbedAudio $audio = null;
  public ?EmbedProvider $provider = null;
  public ?EmbedAuthor $author = null;
  public ?int $flags = null;

  /** @var EmbedField[]|null */
  #[ArrayMapping(EmbedField::class)]
  public ?array $fields = null;

  /** @var Component[]|null */
  #[ArrayMapping(Component::class)]
  public ?array $components = null;
}
