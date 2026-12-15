<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Sticker\{CreateStickerBuilder, ModifyStickerBuilder};
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\Request;
use DiscordWrapper\Parts\{Sticker as PartsSticker, StickerPack, StickerPacks};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Sticker extends AbstractRest
{
  public function getSticker(string $sticker_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "stickers/{$sticker_id}",
      ttl: $ttl,
      part: PartsSticker::class
    );
  }

  public function listStickerPacks(int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'sticker-packs',
      ttl: $ttl,
      part: StickerPacks::class
    );
  }

  public function getStickerPack(string $pack_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "sticker-packs/{$pack_id}",
      ttl: $ttl,
      part: StickerPack::class
    );
  }

  public function listGuildStickers(string $guild_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/stickers",
      ttl: $ttl,
      part: PartsSticker::class,
      many: true
    );
  }

  public function getGuildSticker(string $guild_id, string $sticker_id, int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "guilds/{$guild_id}/stickers/{$sticker_id}",
      ttl: $ttl,
      part: PartsSticker::class
    );
  }

  public function createGuildSticker(string $guild_id, CreateStickerBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "guilds/{$guild_id}/stickers",
      options: [
        'multipart' => $params,
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsSticker::class
    );
  }

  public function modifyGuildSticker(string $guild_id, string $sticker_id, ModifyStickerBuilder|array $params, ?string $reason = null): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::PATCH,
      endpoint: "guilds/{$guild_id}/stickers/{$sticker_id}",
      options: [
        'json' => $params ?: new \stdClass(),
        'headers' => Request::withAuditLogReason(reason: $reason)
      ],
      part: PartsSticker::class
    );
  }

  public function deleteGuildSticker(string $guild_id, string $sticker_id, ?string $reason = null): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::DELETE,
      endpoint: "guilds/{$guild_id}/stickers/{$sticker_id}",
      options: ['headers' => Request::withAuditLogReason(reason: $reason)]
    );
  }
}
