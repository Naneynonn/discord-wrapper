<?php

declare(strict_types=1);

namespace DiscordWrapper;

use DiscordWrapper\Enums\{RequestTypes, Scope};
use DiscordWrapper\Parts\{Authorization, AuthorizationInfo, DiscordError, PartialGuild, Token, User};
use DiscordWrapper\Http\Request;
use DiscordWrapper\Util\Scopes;

use GuzzleHttp\Promise\PromiseInterface;

use InvalidArgumentException;

final readonly class OAuth
{
  private const string BASE_URL = 'https://discord.com';
  private const string AUTHORIZE = self::BASE_URL . '/oauth2/authorize';

  public function __construct(
    private DiscordWrapper $api,
    private ?string $client_id = null,
    private ?string $client_secret = null
  ) {}

  private function requireClientId(): string
  {
    if (empty($this->client_id)) {
      throw new InvalidArgumentException('OAuth client_id is required');
    }

    return $this->client_id;
  }

  private function requireClientSecret(): string
  {
    if (empty($this->client_secret)) {
      throw new InvalidArgumentException('OAuth client_secret is required');
    }

    return $this->client_secret;
  }

  public function urlOauth(string $redirect_uri, Scopes $scope, string $state, ?string $code_verifier = null, array $params = []): string
  {
    if ($state === '') {
      throw new InvalidArgumentException('OAuth state must not be empty');
    }

    $query = [
      'client_id' => $this->requireClientId(),
      'redirect_uri' => $redirect_uri,
      'response_type' => 'code',
      'scope' => $scope->toString(),
      'state' => $state
    ];

    if ($code_verifier !== null) {
      $query['code_challenge'] = self::challenge(code_verifier: $code_verifier);
      $query['code_challenge_method'] = 'S256';
    }

    return self::AUTHORIZE . '?' . http_build_query($query + $params, encoding_type: PHP_QUERY_RFC3986);
  }

  public function urlBot(Scopes $scope = new Scopes(Scope::BOT), array $params = []): string
  {
    return self::AUTHORIZE . '?' . http_build_query([
      'client_id' => $this->requireClientId(),
      'scope' => $scope->toString(),
    ] + $params, encoding_type: PHP_QUERY_RFC3986);
  }

  public static function genState(): string
  {
    return bin2hex(random_bytes(32));
  }

  public static function validateState(string $expected_state, string $state): bool
  {
    return $expected_state !== '' && hash_equals($expected_state, $state);
  }

  public static function genVerifier(): string
  {
    return self::genState();
  }

  public static function challenge(string $code_verifier): string
  {
    if (!preg_match('/^[A-Za-z0-9._~-]{43,128}$/D', $code_verifier)) {
      throw new InvalidArgumentException('Invalid PKCE code verifier');
    }

    return sodium_bin2base64(hash('sha256', $code_verifier, true), SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
  }

  public function init(string $redirect_uri, string $code, string $state, string $expected_state, ?string $code_verifier = null): PromiseInterface
  {
    if (!self::validateState(expected_state: $expected_state, state: $state)) {
      throw new InvalidArgumentException('Invalid OAuth state');
    }

    return $this->getToken(
      redirect_uri: $redirect_uri,
      code: $code,
      code_verifier: $code_verifier
    )->then(
      fn(Token|DiscordError $token): PromiseInterface|DiscordError => $token instanceof DiscordError
        ? $token
        : $this->getUser(access_token: $token->access_token, ttl: 0)
        ->then(
          static fn(User|DiscordError $user): Authorization|DiscordError => $user instanceof DiscordError
            ? $user
            : new Authorization(token: $token, user: $user)
        )
    );
  }

  public function getToken(string $redirect_uri, string $code, ?string $code_verifier = null): PromiseInterface
  {
    if ($code === '') {
      throw new InvalidArgumentException('OAuth code must not be empty');
    }

    if ($this->client_secret === null && $code_verifier === null) {
      throw new InvalidArgumentException('PKCE is required when using no client secret');
    }

    $params = [
      'grant_type' => 'authorization_code',
      'code' => $code,
      'redirect_uri' => $redirect_uri
    ];

    if ($code_verifier !== null) {
      self::challenge(code_verifier: $code_verifier);
      $params['code_verifier'] = $code_verifier;
    }

    return $this->tokenRequest(params: $params);
  }

  public function refreshToken(string $refresh_token): PromiseInterface
  {
    return $this->tokenRequest(params: [
      'grant_type' => 'refresh_token',
      'refresh_token' => $refresh_token
    ]);
  }

  public function getClientCredentialsToken(Scopes $scope): PromiseInterface
  {
    $this->requireClientSecret();

    return $this->tokenRequest(params: [
      'grant_type' => 'client_credentials',
      'scope' => $scope->toString()
    ]);
  }

  public function revokeToken(string $token, ?string $token_type_hint = null): PromiseInterface
  {
    $this->requireClientSecret();

    $params = ['token' => $token];

    if ($token_type_hint !== null) {
      $params['token_type_hint'] = $token_type_hint;
    }

    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: 'oauth2/token/revoke',
      options: $this->form(params: $params)
    );
  }

  public function getAuthorization(Token|string $access_token): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'oauth2/@me',
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      part: AuthorizationInfo::class,
      raw: false
    );
  }

  public function getCurrentBotApplicationInformation(int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'oauth2/applications/@me',
      ttl: $ttl
    );
  }

  public function getAuthorizationServerMetadata(): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: self::BASE_URL . '/.well-known/oauth-authorization-server',
      options: ['auth' => false]
    );
  }

  public function getOpenIdConfiguration(): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: self::BASE_URL . '/.well-known/openid-configuration',
      options: ['auth' => false]
    );
  }

  public function getUser(Token|string $access_token, int $ttl = 0): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'users/@me',
      options: ['headers' => Request::withBearer(access_token: $access_token)],
      ttl: $ttl,
      part: User::class,
      raw: false
    );
  }

  public function getGuilds(Token|string $access_token, array $params = [], int $ttl = 600): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: 'users/@me/guilds',
      options: [
        'query' => $params,
        'headers' => Request::withBearer(access_token: $access_token)
      ],
      ttl: $ttl,
      part: PartialGuild::class,
      many: true,
      raw: false
    );
  }

  public function getGuild(string $guild_id, Token|string $access_token, int $ttl = 600): PromiseInterface
  {
    return $this->getGuilds(access_token: $access_token, ttl: $ttl)
      ->then(
        static fn(array|DiscordError $guilds): PartialGuild|DiscordError|null => $guilds instanceof DiscordError
          ? $guilds
          : array_find($guilds, static fn(PartialGuild $guild): bool => $guild->id === $guild_id)
      );
  }

  public function connectToGuild(string $guild_id, string $user_id, Token|string $access_token): PromiseInterface
  {
    return $this->api->guild->addGuildMember(
      guild_id: $guild_id,
      user_id: $user_id,
      params: ['access_token' => $access_token]
    );
  }

  private function tokenRequest(array $params): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: 'oauth2/token',
      options: $this->form(params: $params),
      part: Token::class,
      raw: false
    );
  }

  private function form(array $params): array
  {
    $client_id = $this->requireClientId();

    if ($this->client_secret === '') {
      throw new InvalidArgumentException('Client secret must not be empty');
    }

    if ($this->client_secret === null) {
      $params['client_id'] = $client_id;
    }

    return [
      'form_params' => $params,
      'auth' => $this->client_secret === null
        ? false
        : [$client_id, $this->client_secret]
    ];
  }
}
