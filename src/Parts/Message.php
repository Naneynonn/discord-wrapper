<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use Carbon\Carbon;
use DiscordWrapper\Enums\MessageType;
use DiscordWrapper\Mapping\ArrayMapping;

final class Message
{
  use ResultTrait;

  public string $id;
  public string $channel_id;
  public PartialUser $author;
  public string $content;
  public Carbon $timestamp;
  public ?Carbon $edited_timestamp = null;
  public bool $tts;
  public bool $mention_everyone;
  public bool $pinned;
  public MessageType $type;
  public int|string|null $nonce = null;
  public ?string $webhook_id = null;
  public ?string $application_id = null;
  public ?PartialApplication $application = null;
  public ?int $flags = null;
  public ?Message $referenced_message = null;
  public ?Thread $thread = null;
  public ?int $position = null;
  public ?User $actor = null;

  /** @var User[] */
  #[ArrayMapping(User::class)]
  public array $mentions;

  /** @var string[] */
  public array $mention_roles;

  /** @var ChannelMention[]|null */
  #[ArrayMapping(ChannelMention::class)]
  public ?array $mention_channels = null;

  /** @var Attachment[] */
  #[ArrayMapping(Attachment::class)]
  public array $attachments;

  /** @var Embed[] */
  #[ArrayMapping(Embed::class)]
  public array $embeds;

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
