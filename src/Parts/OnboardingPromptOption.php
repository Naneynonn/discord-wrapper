<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

final class OnboardingPromptOption
{
  public string $id;
  public string $title;
  public ?string $description;
  public ?Emoji $emoji = null;
  public ?string $emoji_id = null;
  public ?string $emoji_name = null;
  public ?bool $emoji_animated = null;

  /** @var string[] */
  public array $channel_ids;

  /** @var string[] */
  public array $role_ids;
}
