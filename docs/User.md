### Get Current User

#### Properties

| property | type | default |
|----------|------|---------|
| `ttl` | `int` | `600` |
| `access_token` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->getCurrentUser()->wait();

print_r($result);
```

### Get User

#### Properties

| property | type | default |
|----------|------|---------|
| `user_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->getUser(user_id: 'USER_ID')->wait();

print_r($result);
```

### Modify Current User

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `ModifyCurrentUserBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\User\ModifyCurrentUserBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->modifyCurrentUser(
  params: ModifyCurrentUserBuilder::new()->username('ExampleBot')
)->wait();

print_r($result);
```

### Get Current User Guilds

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `GetCurrentUserGuildsBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |
| `access_token` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\User\GetCurrentUserGuildsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->getCurrentUserGuilds(
  params: GetCurrentUserGuildsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### Get Current User Guild Member

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `access_token` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->getCurrentUserGuildMember(
  guild_id: 'GUILD_ID',
  access_token: 'ACCESS_TOKEN'
)->wait();

print_r($result);
```

### Leave Guild

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->leaveGuild(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Create DM

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `array\|string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->createDM(params: ['recipient_id' => 'USER_ID'])->wait();

print_r($result);
```

### Create Group DM

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `CreateGroupDMBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\User\CreateGroupDMBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->createGroupDM(
  params: CreateGroupDMBuilder::new()->accessTokens('USER_ACCESS_TOKEN')
)->wait();

print_r($result);
```

### Get Current User Connections

#### Properties

| property | type | default |
|----------|------|---------|
| `access_token` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->getCurrentUserConnections(access_token: 'ACCESS_TOKEN')->wait();

print_r($result);
```

### Get Current User Application Role Connection

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `access_token` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->getCurrentUserApplicationRoleConnection(
  application_id: 'APPLICATION_ID',
  access_token: 'ACCESS_TOKEN'
)->wait();

print_r($result);
```

### Update Current User Application Role Connection

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `access_token` | `string` | Required |
| `params` | `ApplicationRoleConnectionBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\User\ApplicationRoleConnectionBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->updateCurrentUserApplicationRoleConnection(
  application_id: 'APPLICATION_ID',
  access_token: 'ACCESS_TOKEN',
  params: ApplicationRoleConnectionBuilder::new()
    ->platformName('Example application')
    ->platformUsername('Alice')
)->wait();

print_r($result);
```

### Delete Current User Application Role Connection

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `access_token` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->user->deleteCurrentUserApplicationRoleConnection(
  application_id: 'APPLICATION_ID',
  access_token: 'ACCESS_TOKEN'
)->wait();

print_r($result);
```

