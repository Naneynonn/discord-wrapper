### Get Channel Messages

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `GetMessagesBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Message\GetMessagesBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->getChannelMessages(
  channel_id: 'CHANNEL_ID',
  params: GetMessagesBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### Search Guild Messages

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `MessageSearchBuilder\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\MessageSearchBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->searchGuildMessages(
  guild_id: 'GUILD_ID',
  params: MessageSearchBuilder::new()->content('hello')->limit(25)
)->wait();

print_r($result);
```

### Get Channel Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->getChannelMessage(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID'
)->wait();

print_r($result);
```

### Create Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `MessageBuilder\|array` | Required |
| `multipart` | `bool` | `false` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\MessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->createMessage(
  channel_id: 'CHANNEL_ID',
  params: MessageBuilder::new()->content('Hello!')
)->wait();

print_r($result);
```

### Crosspost Message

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

$result = $api->message->crosspostMessage(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID'
)->wait();

print_r($result);
```

### Create Reaction

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `emoji` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->createReaction(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  emoji: 'EMOJI'
)->wait();

print_r($result);
```

### Delete Own Reaction

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `emoji` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->deleteOwnReaction(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  emoji: 'EMOJI'
)->wait();

print_r($result);
```

### Delete User Reaction

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `emoji` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->deleteUserReaction(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  emoji: 'EMOJI',
  user_id: 'USER_ID'
)->wait();

print_r($result);
```

### Get Reactions

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `emoji` | `string` | Required |
| `params` | `GetReactionsBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Message\GetReactionsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->getReactions(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  emoji: 'EMOJI',
  params: GetReactionsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### Delete All Reactions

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

$result = $api->message->deleteAllReactions(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID'
)->wait();

print_r($result);
```

### Delete All Reactions For Emoji

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `emoji` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->deleteAllReactionsForEmoji(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  emoji: 'EMOJI'
)->wait();

print_r($result);
```

### Edit Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `params` | `MessageBuilder\|array` | Required |
| `multipart` | `bool` | `false` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\MessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->editMessage(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  params: MessageBuilder::new()->content('Updated message')
)->wait();

print_r($result);
```

### Delete Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->deleteMessage(channel_id: 'CHANNEL_ID', message_id: 'MESSAGE_ID')->wait();

print_r($result);
```

### Bulk Delete Messages

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->bulkDeleteMessages(
  channel_id: 'CHANNEL_ID',
  params: ['MESSAGE_ID_1', 'MESSAGE_ID_2']
)->wait();

print_r($result);
```

### Get Channel Pins

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `GetPinsBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Message\GetPinsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->getChannelPins(
  channel_id: 'CHANNEL_ID',
  params: GetPinsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### Pin Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->pinMessage(channel_id: 'CHANNEL_ID', message_id: 'MESSAGE_ID')->wait();

print_r($result);
```

### Unpin Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->message->unpinMessage(channel_id: 'CHANNEL_ID', message_id: 'MESSAGE_ID')->wait();

print_r($result);
```

### Get Pinned Messages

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

$result = $api->message->getPinnedMessages(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

