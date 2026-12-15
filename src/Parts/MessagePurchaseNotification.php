<?php

declare(strict_types=1);

namespace DiscordWrapper\Parts;

use DiscordWrapper\Enums\MessagePurchaseNotificationType;

final class MessagePurchaseNotification
{
  public MessagePurchaseNotificationType $type;
  public ?GuildProductPurchase $guild_product_purchase = null;
}
