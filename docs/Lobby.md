### Create Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `LobbyBuilder\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\LobbyBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->createLobby(
  params: LobbyBuilder::new()->metadata(['mode' => 'casual'])
)->wait();

print_r($result);
```

### Create Or Join Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `access_token` | `string` | Required |
| `params` | `CreateOrJoinLobbyBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\CreateOrJoinLobbyBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->createOrJoinLobby(
  access_token: 'ACCESS_TOKEN',
  params: CreateOrJoinLobbyBuilder::new()
    ->secret('LOBBY_SECRET')
    ->lobbyMetadata(['mode' => 'casual'])
)->wait();

print_r($result);
```

### Get Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->getLobby(lobby_id: 'LOBBY_ID')->wait();

print_r($result);
```

### Modify Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `params` | `LobbyBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\LobbyBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->modifyLobby(
  lobby_id: 'LOBBY_ID',
  params: LobbyBuilder::new()->metadata(['mode' => 'ranked'])
)->wait();

print_r($result);
```

### Delete Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->deleteLobby(lobby_id: 'LOBBY_ID')->wait();

print_r($result);
```

### Add Lobby Member

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `LobbyMemberBuilder\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\LobbyMemberBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->addLobbyMember(
  lobby_id: 'LOBBY_ID',
  user_id: 'USER_ID',
  params: LobbyMemberBuilder::new()->metadata(['team' => 'blue'])
)->wait();

print_r($result);
```

### Bulk Update Lobby Members

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `params` | `BulkLobbyMembersBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\BulkLobbyMembersBuilder;
use DiscordWrapper\Builder\Lobby\LobbyMemberBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->bulkUpdateLobbyMembers(
  lobby_id: 'LOBBY_ID',
  params: BulkLobbyMembersBuilder::new()
    ->upsert('USER_ID', LobbyMemberBuilder::new()->metadata(['team' => 'blue']))
)->wait();

print_r($result);
```

### Remove Lobby Member

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->removeLobbyMember(lobby_id: 'LOBBY_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Leave Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `access_token` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->leaveLobby(lobby_id: 'LOBBY_ID', access_token: 'ACCESS_TOKEN')->wait();

print_r($result);
```

### Link Channel To Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `channel_id` | `string` | Required |
| `access_token` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->linkChannelToLobby(
  lobby_id: 'LOBBY_ID',
  channel_id: 'CHANNEL_ID',
  access_token: 'ACCESS_TOKEN'
)->wait();

print_r($result);
```

### Unlink Channel From Lobby

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `access_token` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->unlinkChannelFromLobby(
  lobby_id: 'LOBBY_ID',
  access_token: 'ACCESS_TOKEN'
)->wait();

print_r($result);
```

### Send Lobby Message

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `access_token` | `string` | Required |
| `params` | `LobbyMessageBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\LobbyMessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->sendLobbyMessage(
  lobby_id: 'LOBBY_ID',
  access_token: 'ACCESS_TOKEN',
  params: LobbyMessageBuilder::new()->content('Hello!')
)->wait();

print_r($result);
```

### Get Lobby Messages

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `access_token` | `string` | Required |
| `params` | `array\|int` | `[]` |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->getLobbyMessages(
  lobby_id: 'LOBBY_ID',
  access_token: 'ACCESS_TOKEN',
  params: ['limit' => 25]
)->wait();

print_r($result);
```

### Update Lobby Message Moderation Metadata

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `message_id` | `string` | Required |
| `params` | `ModerationMetadataBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Lobby\ModerationMetadataBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->updateLobbyMessageModerationMetadata(
  lobby_id: 'LOBBY_ID',
  message_id: 'MESSAGE_ID',
  params: ModerationMetadataBuilder::new()->set('status', 'reviewed')
)->wait();

print_r($result);
```

### Create Lobby Channel Invite For Self

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `access_token` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->createLobbyChannelInviteForSelf(
  lobby_id: 'LOBBY_ID',
  access_token: 'ACCESS_TOKEN'
)->wait();

print_r($result);
```

### Create Lobby Channel Invite For User

#### Properties

| property | type | default |
|----------|------|---------|
| `lobby_id` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->lobby->createLobbyChannelInviteForUser(
  lobby_id: 'LOBBY_ID',
  user_id: 'USER_ID'
)->wait();

print_r($result);
```

