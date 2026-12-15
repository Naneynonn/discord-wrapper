<?php

declare(strict_types=1);

namespace DiscordWrapper\Builder;

use DiscordWrapper\Builder\Message\{AllowedMentionsBuilder, PollBuilder, SharedClientThemeBuilder};
use DiscordWrapper\Enums\{MessageFlag, MessageReferenceType};
use InvalidArgumentException;

final class MessageBuilder
{
  use GetNew;

  private array $data = [];
  private array $files = [];

  public static function create(): self
  {
    return self::new();
  }

  public function content(?string $content): self
  {
    if ($content !== null && preg_match('/\A.{0,2000}\z/us', $content) !== 1) {
      throw new InvalidArgumentException('Invalid message content');
    }
    $this->data['content'] = $content;
    return $this;
  }

  public function tts(bool $tts = true): self
  {
    $this->data['tts'] = $tts;
    return $this;
  }

  public function nonce(int|string $nonce): self
  {
    if (preg_match('/\A.{1,25}\z/us', (string) $nonce) !== 1) {
      throw new InvalidArgumentException('Invalid nonce');
    }
    $this->data['nonce'] = $nonce;
    return $this;
  }

  public function enforceNonce(bool $enforce_nonce = true): self
  {
    $this->data['enforce_nonce'] = $enforce_nonce;
    return $this;
  }

  public function addEmbed(EmbedBuilder|array $embed): self
  {
    if (count($this->data['embeds'] ?? []) >= 10) {
      throw new InvalidArgumentException('At most 10 embeds are allowed');
    }
    $this->data['embeds'][] = is_array($embed) ? $embed : $embed->get();
    return $this;
  }

  public function clearEmbeds(): self
  {
    $this->data['embeds'] = [];
    return $this;
  }

  public function addComponent(object|array $component): self
  {
    if (!is_array($component)) {
      if (!is_callable([$component, 'toArray'])) {
        throw new InvalidArgumentException('Invalid component builder');
      }
      $component = $component->toArray();
    }
    $this->data['components'][] = $component;
    return $this;
  }

  public function clearComponents(): self
  {
    $this->data['components'] = [];
    return $this;
  }

  public function flags(MessageFlag ...$flags): self
  {
    $value = 0;
    foreach ($flags as $flag) {
      $value |= $flag->value;
    }
    return $this->flagMask($value);
  }

  public function flagMask(int $flags): self
  {
    if ($flags < 0) {
      throw new InvalidArgumentException('Invalid message flags');
    }
    $this->data['flags'] = $flags;
    return $this;
  }

  public function componentsV2(): self
  {
    $this->data['flags'] = ($this->data['flags'] ?? 0) | MessageFlag::IS_COMPONENTS_V2->value;
    return $this;
  }

  public function allowedMentions(AllowedMentionsBuilder|array|null $mentions): self
  {
    $this->data['allowed_mentions'] = is_array($mentions) ? ($mentions ?: new \stdClass()) : $mentions?->get();
    return $this;
  }

  public function reference(string $message_id, ?string $channel_id = null, ?string $guild_id = null, bool $fail_if_not_exists = true, MessageReferenceType $type = MessageReferenceType::DEFAULT): self
  {
    if ($type === MessageReferenceType::FORWARD && $channel_id === null) {
      throw new InvalidArgumentException('Forward requires a channel ID');
    }
    $this->data['message_reference'] = array_filter([
      'type' => $type->value,
      'message_id' => $message_id,
      'channel_id' => $channel_id,
      'guild_id' => $guild_id,
      'fail_if_not_exists' => $type === MessageReferenceType::DEFAULT ? $fail_if_not_exists : null
    ], static fn(mixed $value): bool => $value !== null);
    return $this;
  }

  public function forward(string $message_id, string $channel_id, ?string $guild_id = null): self
  {
    return $this->reference(message_id: $message_id, channel_id: $channel_id, guild_id: $guild_id, type: MessageReferenceType::FORWARD);
  }

  public function stickerIds(string ...$ids): self
  {
    $ids = array_values(array_unique($ids));
    if (count($ids) > 3) {
      throw new InvalidArgumentException('At most 3 stickers are allowed');
    }
    $this->data['sticker_ids'] = $ids;
    return $this;
  }

  public function poll(PollBuilder|array|null $poll): self
  {
    $this->data['poll'] = is_array($poll) ? $poll : $poll?->get();
    return $this;
  }

  public function sharedClientTheme(SharedClientThemeBuilder|array $theme): self
  {
    $this->data['shared_client_theme'] = is_array($theme) ? $theme : $theme->get();
    return $this;
  }

  public function keepAttachment(string $id, ?string $filename = null, ?string $description = null): self
  {
    $this->data['attachments'][] = array_filter(['id' => $id, 'filename' => $filename, 'description' => $description], static fn(?string $value): bool => $value !== null);
    return $this;
  }

  public function clearAttachments(): self
  {
    $this->data['attachments'] = [];
    $this->files = [];
    return $this;
  }

  public function file(string $filename, string $contents, ?string $description = null, ?float $duration_secs = null, ?string $waveform = null): self
  {
    if ($filename === '' || count($this->data['attachments'] ?? []) >= 10 || ($description !== null && preg_match('/\A.{0,1024}\z/us', $description) !== 1)) {
      throw new InvalidArgumentException('Invalid attachment or too many attachments');
    }
    $id = count($this->files);
    $attachment = ['id' => $id, 'filename' => $filename];
    if ($description !== null) {
      $attachment['description'] = $description;
    }
    if ($duration_secs !== null) {
      if (!is_finite($duration_secs) || $duration_secs <= 0) {
        throw new InvalidArgumentException('Invalid audio duration');
      }
      $attachment['duration_secs'] = $duration_secs;
    }
    if ($waveform !== null) {
      if (base64_decode($waveform, true) === false) {
        throw new InvalidArgumentException('Invalid audio waveform');
      }
      $attachment['waveform'] = $waveform;
    }
    $this->data['attachments'][] = $attachment;
    $this->files[] = ['name' => "files[{$id}]", 'contents' => $contents, 'filename' => $filename];
    return $this;
  }

  public function hasFiles(): bool
  {
    return $this->files !== [];
  }

  private function payload(bool $edit = false): array
  {
    $data = $this->data;
    if (count($data['attachments'] ?? []) > 10) {
      throw new InvalidArgumentException('At most 10 attachments are allowed');
    }
    self::validateEmbedLength($data['embeds'] ?? []);
    $v2 = (($data['flags'] ?? 0) & MessageFlag::IS_COMPONENTS_V2->value) !== 0;
    if ($v2 && array_any(['content', 'embeds', 'sticker_ids', 'poll', 'shared_client_theme'], static fn(string $key): bool => isset($data[$key]) && $data[$key] !== [] && ($key !== 'content' || $data[$key] !== ''))) {
      throw new InvalidArgumentException('Components V2 cannot be combined with legacy message content');
    }
    if ($edit) {
      foreach (['nonce', 'enforce_nonce', 'tts', 'message_reference', 'shared_client_theme'] as $key) {
        if (array_key_exists($key, $data)) {
          throw new InvalidArgumentException("{$key} is not editable");
        }
      }
      if ($v2) {
        $data['content'] = null;
        $data['embeds'] = [];
        $data['sticker_ids'] = [];
        $data['poll'] = null;
      } elseif (array_key_exists('poll', $data) || array_key_exists('sticker_ids', $data)) {
        throw new InvalidArgumentException('Poll and stickers cannot be edited');
      }
    } elseif ($v2) {
      unset($data['content'], $data['embeds'], $data['sticker_ids'], $data['poll'], $data['shared_client_theme']);
    }
    return $data;
  }

  private static function validateEmbedLength(array $embeds): void
  {
    $length = 0;
    foreach ($embeds as $embed) {
      $texts = [$embed['title'] ?? '', $embed['description'] ?? '', $embed['footer']['text'] ?? '', $embed['author']['name'] ?? ''];
      foreach ($embed['fields'] ?? [] as $field) {
        $texts[] = $field['name'] ?? '';
        $texts[] = $field['value'] ?? '';
      }
      foreach ($texts as $text) {
        $count = preg_match_all('/./us', trim($text));
        if ($count === false || ($length += $count) > 6000) {
          throw new InvalidArgumentException('Total embed text exceeds 6000 characters or is invalid UTF-8');
        }
      }
    }
  }

  private function createPayload(): array
  {
    $data = $this->payload();
    if (array_any($data['attachments'] ?? [], static fn(array $attachment): bool => is_string($attachment['id']))) {
      throw new InvalidArgumentException('Existing attachments can only be retained when editing');
    }
    $allowed = MessageFlag::SUPPRESS_EMBEDS->value | MessageFlag::SUPPRESS_NOTIFICATIONS->value | MessageFlag::IS_VOICE_MESSAGE->value | MessageFlag::IS_COMPONENTS_V2->value;
    if ((($data['flags'] ?? 0) & ~$allowed) !== 0) {
      throw new InvalidArgumentException('Invalid flags for creating a message');
    }
    if (!$this->hasFiles() && ($data['message_reference']['type'] ?? null) !== MessageReferenceType::FORWARD->value
      && !array_any(['content', 'embeds', 'sticker_ids', 'components', 'poll', 'shared_client_theme'], static fn(string $key): bool => isset($data[$key]) && $data[$key] !== '' && $data[$key] !== [])) {
      throw new InvalidArgumentException('Message requires content');
    }
    return $data;
  }

  public function get(): array
  {
    if ($this->hasFiles()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading files');
    }
    return $this->payload();
  }

  public function toArray(): array
  {
    return $this->get();
  }

  public function getForCreate(): array
  {
    if ($this->hasFiles()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading files');
    }
    return $this->createPayload();
  }

  public function getForModify(): array
  {
    if ($this->hasFiles()) {
      throw new InvalidArgumentException('Use getMultipart() when uploading files');
    }
    return $this->payload(edit: true);
  }

  public function getMultipart(bool $edit = false): array
  {
    $data = $edit ? $this->payload(edit: true) : $this->createPayload();
    return [
      ['name' => 'payload_json', 'contents' => json_encode($data ?: new \stdClass(), JSON_THROW_ON_ERROR)],
      ...$this->files
    ];
  }
}
