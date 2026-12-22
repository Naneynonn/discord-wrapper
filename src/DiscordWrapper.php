<?php

declare(strict_types=1);

namespace DiscordWrapper;

use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\{HttpClient, Request, Response};
use DiscordWrapper\Mapping\Mapper;
use DiscordWrapper\Parts\DiscordError;
use DiscordWrapper\Rest\{Apps, Audit, Automod, Channel, Emoji, Entitlement, Guild, Invite, Lobby, Message, Poll, Sku, Soundboard, Stage, Sticker, Subscription, User, Voice, Webhook};
use DiscordWrapper\Util\Cache;

use GuzzleHttp\Promise\PromiseInterface;
use Predis\Client as RedisClient;

use InvalidArgumentException;

final class DiscordWrapper
{
  public private(set) Apps $apps {
    get => $this->apps ??= new Apps(api: $this);
  }

  public private(set) Audit $audit {
    get => $this->audit ??= new Audit(api: $this);
  }

  public private(set) Automod $automod {
    get => $this->automod ??= new Automod(api: $this);
  }

  public private(set) Channel $channel {
    get => $this->channel ??= new Channel(api: $this);
  }

  public private(set) Emoji $emoji {
    get => $this->emoji ??= new Emoji(api: $this);
  }

  public private(set) Entitlement $entitlement {
    get => $this->entitlement ??= new Entitlement(api: $this);
  }

  public private(set) Guild $guild {
    get => $this->guild ??= new Guild(api: $this);
  }

  public private(set) Invite $invite {
    get => $this->invite ??= new Invite(api: $this);
  }

  public private(set) Lobby $lobby {
    get => $this->lobby ??= new Lobby(api: $this);
  }

  public private(set) Message $message {
    get => $this->message ??= new Message(api: $this);
  }

  public private(set) OAuth $oauth {
    get => $this->oauth ??= new OAuth(api: $this);
  }

  public private(set) Poll $poll {
    get => $this->poll ??= new Poll(api: $this);
  }

  public private(set) Sku $sku {
    get => $this->sku ??= new Sku(api: $this);
  }

  public private(set) Soundboard $soundboard {
    get => $this->soundboard ??= new Soundboard(api: $this);
  }

  public private(set) Stage $stage {
    get => $this->stage ??= new Stage(api: $this);
  }

  public private(set) Sticker $sticker {
    get => $this->sticker ??= new Sticker(api: $this);
  }

  public private(set) Subscription $subscription {
    get => $this->subscription ??= new Subscription(api: $this);
  }

  public private(set) User $user {
    get => $this->user ??= new User(api: $this);
  }

  public private(set) Voice $voice {
    get => $this->voice ??= new Voice(api: $this);
  }

  public private(set) Webhook $webhook {
    get => $this->webhook ??= new Webhook(api: $this);
  }

  private readonly HttpClient $http;

  public function __construct(
    private readonly ?string $token = null,
    private readonly RedisClient $redis = new RedisClient(options: ['prefix' => 'dw:']),
    ?array $proxy = null,
    bool $retry = true,
    float $timeout = 10.0,
    float $connectTimeout = 3.0,
    private readonly bool $raw = false
  ) {
    if ($token === '') {
      throw new InvalidArgumentException('Token must not be empty');
    }

    $this->http = new HttpClient(proxy: $proxy, retry: $retry, timeout: $timeout, connectTimeout: $connectTimeout);
  }

  /** @param class-string|null $part */
  public function request(RequestTypes $method, string $endpoint, array $options = [], int $ttl = 0, ?string $part = null, bool $many = false, ?bool $raw = null, bool $allowEmpty = false): PromiseInterface
  {
    $options = Request::options(token: $this->token, options: $options);

    $promise = Cache::request(
      redis: $this->redis,
      fn: fn() => $this->http
        ->request(method: $method, url: $endpoint, options: $options)
        ->then(Response::decode(...)),
      params: [
        'endpoint' => $endpoint,
        'options'  => $options
      ],
      ttl: self::ttl(method: $method, ttl: $ttl)
    );

    if ($raw ?? $this->raw) {
      return $promise->then(
        static fn(array|string|DiscordError $data): array|string => $data instanceof DiscordError
          ? $data->toArray()
          : $data
      );
    }

    if ($part === null) {
      return $promise;
    }

    return $promise->then(
      static fn(array|DiscordError $data): object|array => $data instanceof DiscordError || ($allowEmpty && $data === [])
        ? $data
        : (
          $many
          ? Mapper::mapArray(data: $data, part: $part)
          : Mapper::map(data: $data, part: $part)
        )
    );
  }

  private static function ttl(RequestTypes $method, int $ttl): int
  {
    return $method === RequestTypes::GET ? $ttl : 0;
  }
}
