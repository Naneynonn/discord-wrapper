<?php

require 'vendor/autoload.php';

use Naneynonn\Webhook\WebhookClient;
use Naneynonn\Webhook\WebhookMessage;
use Naneynonn\Builder\EmbedBuilder;

$webhook = new WebhookClient('https://discord.com/api/webhooks/855841367732912169/qCMMqxcS0uK1620xOD9fnUhVvumoY4qQxNGLXj9D3WjWeFQZTEUB1oLzBnRFqHoRd3qn');

// Simple text
$webhook->send(
  WebhookMessage::create()
    ->content('Hello World!')
    ->username('My Webhook')
);

// With embed
$webhook->send(
  WebhookMessage::create()
    ->content('Check this out:')
    ->addEmbed(
      EmbedBuilder::create()
        ->title('Server Status')
        ->description('All systems operational')
        ->color(0x00FF00)
        ->addField('Uptime', '99.9%', inline: true)
        ->addField('Latency', '42ms', inline: true)
        ->timestamp(date('c'))
    )
);

// Edit / delete
// $response = $webhook->send(WebhookMessage::create()->content('temp'), wait: true);
// $webhook->edit($response['id'], WebhookMessage::create()->content('edited!'));
// $webhook->delete($response['id']);
