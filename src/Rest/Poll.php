<?php

declare(strict_types=1);

namespace DiscordWrapper\Rest;

use DiscordWrapper\Builder\Poll\GetAnswerVotersBuilder;
use DiscordWrapper\Enums\RequestTypes;
use DiscordWrapper\Parts\{Message, PollAnswerVoters};

use GuzzleHttp\Promise\PromiseInterface;

final readonly class Poll extends AbstractRest
{
  public function getAnswerVoters(string $channel_id, string $message_id, int $answer_id, GetAnswerVotersBuilder|array $params = [], int $ttl = 600): PromiseInterface
  {
    $params = is_array($params) ? $params : $params->get();

    return $this->api->request(
      method: RequestTypes::GET,
      endpoint: "channels/{$channel_id}/polls/{$message_id}/answers/{$answer_id}",
      options: ['query' => $params],
      ttl: $ttl,
      part: PollAnswerVoters::class
    );
  }

  public function endPoll(string $channel_id, string $message_id): PromiseInterface
  {
    return $this->api->request(
      method: RequestTypes::POST,
      endpoint: "channels/{$channel_id}/polls/{$message_id}/expire",
      part: Message::class
    );
  }
}
