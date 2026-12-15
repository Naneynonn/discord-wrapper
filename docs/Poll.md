### Get Answer Voters

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `answer_id` | `int` | Required |
| `params` | `GetAnswerVotersBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Poll\GetAnswerVotersBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->poll->getAnswerVoters(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  answer_id: 1,
  params: GetAnswerVotersBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### End Poll

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->poll->endPoll(channel_id: 'CHANNEL_ID', message_id: 'MESSAGE_ID')->wait();

print_r($result);
```

