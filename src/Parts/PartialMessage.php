<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\MessageType;
use DiscordWrapper\Mapping\ArrayMapping;

final class PartialMessage
{
  public ?string $id = null;
  public ?string $channel_id = null;
  public ?PartialUser $author = null;
  public ?string $content = null;
  public ?Carbon $timestamp = null;
  public ?Carbon $edited_timestamp = null;
  public ?bool $tts = null;
  public ?bool $mention_everyone = null;
  public ?bool $pinned = null;
  public ?MessageType $type = null;
  public int|string|null $nonce = null;
  public ?string $webhook_id = null;
  public ?string $application_id = null;
  public ?PartialApplication $application = null;
  public ?int $flags = null;
  public ?Message $referenced_message = null;
  public ?Thread $thread = null;
  public ?int $position = null;
  public ?User $actor = null;

  /** @var User[]|null */
  #[ArrayMapping(User::class)]
  public ?array $mentions = null;

  /** @var string[]|null */
  public ?array $mention_roles = null;

  /** @var ChannelMention[]|null */
  #[ArrayMapping(ChannelMention::class)]
  public ?array $mention_channels = null;

  /** @var Attachment[]|null */
  #[ArrayMapping(Attachment::class)]
  public ?array $attachments = null;

  /** @var Embed[]|null */
  #[ArrayMapping(Embed::class)]
  public ?array $embeds = null;

  /** @var Reaction[]|null */
  #[ArrayMapping(Reaction::class)]
  public ?array $reactions = null;
  public ?MessageActivity $activity = null;
  public ?MessageReference $message_reference = null;

  /** @var MessageSnapshot[]|null */
  #[ArrayMapping(MessageSnapshot::class)]
  public ?array $message_snapshots = null;
  public ?MessageInteractionMetadata $interaction_metadata = null;
  public ?MessageInteraction $interaction = null;

  /** @var Component[]|null */
  #[ArrayMapping(Component::class)]
  public ?array $components = null;

  /** @var StickerItem[]|null */
  #[ArrayMapping(StickerItem::class)]
  public ?array $sticker_items = null;

  /** @var Sticker[]|null */
  #[ArrayMapping(Sticker::class)]
  public ?array $stickers = null;
  public ?RoleSubscriptionData $role_subscription_data = null;
  public ?ResolvedData $resolved = null;
  public ?Poll $poll = null;
  public ?MessageCall $call = null;
  public ?SharedClientTheme $shared_client_theme = null;
  public ?MessagePurchaseNotification $purchase_notification = null;
  public ?string $guild_id = null;
  public ?bool $hit = null;
}
