<?php

declare(strict_types=1);

namespace DiscordWrapper;

use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Http\{HttpClient, Request, Response};
use DiscordWrapper\Mapping\Mapper;
use DiscordWrapper\Parts\{DiscordError, Token};
use DiscordWrapper\Rest\{Apps, Audit, Automod, Channel, Emoji, Entitlement, Guild, Invite, Lobby, Message, Poll, Sku, Soundboard, Stage, Sticker, Subscription, User, Voice, Webhook};
use DiscordWrapper\Util\Cache;

use GuzzleHttp\Promise\{Create, PromiseInterface};
use Predis\Client as RedisClient;

use InvalidArgumentException;
use WeakMap;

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
    get => $this->oauth ??= new OAuth(api: $this, client_id: $this->client_id, client_secret: $this->client_secret);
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
  /** @var WeakMap<Token, PromiseInterface> */
  private readonly WeakMap $refreshing;

  public function __construct(
    private readonly ?string $token = null,
    private readonly ?string $client_id = null,
    private readonly ?string $client_secret = null,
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

    $this->refreshing = new WeakMap();

    $this->http = new HttpClient(proxy: $proxy, retry: $retry, timeout: $timeout, connectTimeout: $connectTimeout);
  }

  /** @param class-string|null $part */
  public function request(RequestTypes $method, string $endpoint, array $options = [], int $ttl = 0, ?string $part = null, bool $many = false, ?bool $raw = null, bool $allowEmpty = false): PromiseInterface
  {
    $options = Request::options(token: $this->token, options: $options);

    $bearer = $options['headers']['authorization'] ?? null;
    $json = $options['json'] ?? null;

    $body = match (true) {
      is_array($json) => $json['access_token'] ?? null,
      $json instanceof \stdClass => $json->access_token ?? null,
      default => null
    };

    $inBody = $body instanceof Token;

    if ($inBody && $bearer instanceof Token) {
      throw new InvalidArgumentException('Token objects cannot be used in both headers and JSON');
    }

    $access_token = $inBody ? $body : $bearer;

    $promise = $access_token instanceof Token
      ? $this->sendWithToken(method: $method, endpoint: $endpoint, options: $options, ttl: $ttl, token: $access_token, inBody: $inBody)
      : $this->send(method: $method, endpoint: $endpoint, options: $options, ttl: $ttl);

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

  private function send(RequestTypes $method, string $endpoint, array $options, int $ttl): PromiseInterface
  {
    return Cache::request(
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
  }

  private function sendWithToken(RequestTypes $method, string $endpoint, array $options, int $ttl, Token $token, bool $inBody): PromiseInterface
  {
    $send = function (Token $token) use ($method, $endpoint, $options, $ttl, $inBody): PromiseInterface {
      if ($inBody) {
        $options['json'] = (array) $options['json'];
        $options['json']['access_token'] = $token->access_token;
      } else {
        $options['headers']['authorization'] = 'Bearer ' . $token->access_token;
      }

      return $this->send(method: $method, endpoint: $endpoint, options: $options, ttl: $ttl);
    };

    $refresh = fn(): PromiseInterface => $this->refreshAccessToken($token)
      ->then(
        static fn(Token|DiscordError $result): PromiseInterface|DiscordError => $result->isError()
          ? $result
          : $send($result)
      );

    if ($token->isExpired()) {
      return $refresh();
    }

    if ($inBody) {
      return $send($token);
    }

    $access_token = $token->access_token;

    return $send($token)->then(
      static function (array|string|DiscordError $result) use ($token, $access_token, $send, $refresh): array|string|DiscordError|PromiseInterface {
        if (!$result instanceof DiscordError || !$result->isUnauthorized()) {
          return $result;
        }

        return $token->access_token !== $access_token
          ? $send($token)
          : $refresh();
      }
    );
  }

  private static function ttl(RequestTypes $method, int $ttl): int
  {
    return $method === RequestTypes::GET ? $ttl : 0;
  }

  private function refreshAccessToken(Token $token): PromiseInterface
  {
    $promise = $this->refreshing[$token] ?? null;

    if ($promise?->getState() === PromiseInterface::PENDING) {
      return $promise;
    }

    if (empty($token->refresh_token)) {
      throw new InvalidArgumentException('Refresh token is required');
    }

    return $this->refreshing[$token] = $this->oauth
      ->refreshToken(refresh_token: $token->refresh_token)
      ->then(
        function (Token|DiscordError $result) use ($token): Token|DiscordError {
          unset($this->refreshing[$token]);

          if ($result->isError()) {
            return $result;
          }

          $token->applyRefresh($result);

          return $token;
        },
        function (mixed $reason) use ($token): PromiseInterface {
          unset($this->refreshing[$token]);

          return Create::rejectionFor($reason);
        }
      );
  }
}
