### Create Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `WebhookBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->createWebhook(
  channel_id: 'CHANNEL_ID',
  params: WebhookBuilder::new()->name('Example webhook')
)->wait();

print_r($result);
```

### Get Channel Webhooks

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->getChannelWebhooks(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Get Guild Webhooks

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->getGuildWebhooks(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->getWebhook(webhook_id: 'WEBHOOK_ID')->wait();

print_r($result);
```

### Get Webhook With Token

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->getWebhookWithToken(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN'
)->wait();

print_r($result);
```

### Modify Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `params` | `WebhookBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->modifyWebhook(
  webhook_id: 'WEBHOOK_ID',
  params: WebhookBuilder::new()->name('Updated webhook')->channelId('CHANNEL_ID')
)->wait();

print_r($result);
```

### Modify Webhook With Token

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `params` | `WebhookBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->modifyWebhookWithToken(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  params: WebhookBuilder::new()->name('Updated webhook')
)->wait();

print_r($result);
```

### Delete Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->deleteWebhook(webhook_id: 'WEBHOOK_ID')->wait();

print_r($result);
```

### Delete Webhook With Token

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->deleteWebhookWithToken(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN'
)->wait();

print_r($result);
```

### Execute Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `params` | `WebhookMessageBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookMessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->executeWebhook(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  params: WebhookMessageBuilder::new()->content('Hello!')->wait()
)->wait();

print_r($result);
```

### Execute Slack Compatible Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `params` | `array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->executeSlackCompatibleWebhook(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  params: ['json' => ['text' => 'Hello!']]
)->wait();

print_r($result);
```

### Execute Git Hub Compatible Webhook

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `params` | `array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->executeGitHubCompatibleWebhook(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  params: ['headers' => ['X-GitHub-Event' => 'push'], 'json' => json_decode(file_get_contents('github-event.json'), true, flags: JSON_THROW_ON_ERROR)]
)->wait();

print_r($result);
```

Provide the referenced local file before running this example.

### Get Webhook Message

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `message_id` | `string` | Required |
| `params` | `WebhookMessageQueryBuilder\|array` | `[]` |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookMessageQueryBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->getWebhookMessage(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  message_id: 'MESSAGE_ID',
  params: WebhookMessageQueryBuilder::new()->threadId('THREAD_ID')
)->wait();

print_r($result);
```

### Edit Webhook Message

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `message_id` | `string` | Required |
| `params` | `WebhookMessageBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookMessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->editWebhookMessage(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  message_id: 'MESSAGE_ID',
  params: WebhookMessageBuilder::new()->content('Updated message')
)->wait();

print_r($result);
```

### Delete Webhook Message

#### Properties

| property | type | default |
|----------|------|---------|
| `webhook_id` | `string` | Required |
| `webhook_token` | `string` | Required |
| `message_id` | `string` | Required |
| `params` | `WebhookMessageQueryBuilder\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Webhook\WebhookMessageQueryBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->webhook->deleteWebhookMessage(
  webhook_id: 'WEBHOOK_ID',
  webhook_token: 'WEBHOOK_TOKEN',
  message_id: 'MESSAGE_ID',
  params: WebhookMessageQueryBuilder::new()->threadId('THREAD_ID')
)->wait();

print_r($result);
```

