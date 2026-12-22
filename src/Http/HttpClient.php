<?php

declare(strict_types=1);

namespace DiscordWrapper\Http;

use DiscordWrapper\Enums\RequestTypes;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\PromiseInterface;

final class HttpClient
{
  private const string VERSION = '4.0';
  private const string API_VERSION = 'v10';

  private const string BASE_URI = 'https://discord.com/api/' . self::API_VERSION . '/';
  private const string USER_AGENT = 'DiscordWrapper/' . self::VERSION;

  private readonly GuzzleClient $guzzle;

  public function __construct(?array $proxy = null, bool $retry = true, ?string $baseUri = null, float $timeout = 10.0, float $connectTimeout = 3.0)
  {
    $handler = HandlerStack::create();

    if ($retry) {
      $handler->push(RateLimit::retry(), 'retry');
    }

    $this->guzzle = new GuzzleClient([
      'base_uri' => $baseUri ?? self::BASE_URI,
      'handler'  => $handler,

      RequestOptions::HEADERS => [
        'User-Agent' => self::USER_AGENT
      ],

      RequestOptions::PROXY           => $proxy,
      RequestOptions::HTTP_ERRORS     => false,
      RequestOptions::TIMEOUT         => $timeout,
      RequestOptions::CONNECT_TIMEOUT => $connectTimeout,
      RequestOptions::VERSION         => '2.0',
    ]);
  }

  public function request(RequestTypes $method, string $url, array $options = []): PromiseInterface
  {
    return $this->guzzle->requestAsync(method: $method->value, uri: $url, options: $options);
  }
}
