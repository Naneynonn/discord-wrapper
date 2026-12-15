### Create Stage Instance

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `CreateStageInstanceBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Stage\CreateStageInstanceBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->stage->createStageInstance(
  params: CreateStageInstanceBuilder::new()
    ->channelId('STAGE_CHANNEL_ID')
    ->topic('Community discussion')
)->wait();

print_r($result);
```

### Get Stage Instance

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

$result = $api->stage->getStageInstance(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Modify Stage Instance

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ModifyStageInstanceBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Stage\ModifyStageInstanceBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->stage->modifyStageInstance(
  channel_id: 'CHANNEL_ID',
  params: ModifyStageInstanceBuilder::new()->topic('Updated topic')
)->wait();

print_r($result);
```

### Delete Stage Instance

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->stage->deleteStageInstance(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

