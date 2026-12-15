<?php

require 'vendor/autoload.php';

use Naneynonn\Webhook\WebhookClient;
use Naneynonn\Webhook\WebhookMessage;
use Naneynonn\Enums\SeparatorSpacing;

use Naneynonn\Builder\Component\{
  TextDisplay,
  Separator,
  Container,
  MediaGallery,
  ActionRow,
  Button
};

$webhook = new WebhookClient('https://discord.com/api/webhooks/855841367732912169/qCMMqxcS0uK1620xOD9fnUhVvumoY4qQxNGLXj9D3WjWeFQZTEUB1oLzBnRFqHoRd3qn');

$result = $webhook->send(
  WebhookMessage::create()
    ->componentsV2()
    ->addComponent(
      Container::create()
        ->accentColor(0x5865F2)
        ->addComponent(TextDisplay::create('## Server Alert'))
        ->addComponent(Separator::create()->spacing(SeparatorSpacing::SMALL))
        ->addComponent(TextDisplay::create('CPU usage is at **95%**. Consider scaling up.'))
        ->addComponent(
          MediaGallery::create()
            ->addItem('https://cdn.discordapp.com/icons/934073000117026866/a_57a1285530a7b584f6b8ffea4554acfa.webp?size=512&animated=true', 'Описание картинки')
        )
        ->addComponent(
          ActionRow::create()
            ->addComponent(Button::link('https://dashboard.example.com', 'Dashboard'))
        )
    ),
  wait: true  // чтобы увидеть ответ
);

// echo json_encode($result, JSON_PRETTY_PRINT) . "\n";
