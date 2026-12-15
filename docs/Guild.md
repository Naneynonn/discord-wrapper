### Get Guild

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `array\|bool` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuild(guild_id: 'GUILD_ID', params: ['with_counts' => true])->wait();

print_r($result);
```

### Get Guild Preview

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

$result = $api->guild->getGuildPreview(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Modify Guild

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `GuildBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\GuildBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuild(
  guild_id: 'GUILD_ID',
  params: GuildBuilder::new()->name('Example server')
)->wait();

print_r($result);
```

### Get Guild Channels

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

$result = $api->guild->getGuildChannels(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Create Guild Channel

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `ChannelBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ChannelBuilder;
use DiscordWrapper\Enums\ChannelType;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->createGuildChannel(
  guild_id: 'GUILD_ID',
  params: ChannelBuilder::new()->name('general')->type(ChannelType::GUILD_TEXT)
)->wait();

print_r($result);
```

### Modify Guild Channel Positions

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `ChannelPositionsBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ChannelPositionsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildChannelPositions(
  guild_id: 'GUILD_ID',
  params: ChannelPositionsBuilder::new()->add('CHANNEL_ID', 1)
)->wait();

print_r($result);
```

### List Active Guild Threads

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

$result = $api->guild->listActiveGuildThreads(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Member

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildMember(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### List Guild Members

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `ListMembersBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ListMembersBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->listGuildMembers(
  guild_id: 'GUILD_ID',
  params: ListMembersBuilder::new()->limit(100)
)->wait();

print_r($result);
```

### Search Guild Members

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `SearchMembersBuilder\|array` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\SearchMembersBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->searchGuildMembers(
  guild_id: 'GUILD_ID',
  params: SearchMembersBuilder::new()->query('Alice')->limit(25)
)->wait();

print_r($result);
```

### Get Guild Member Permissions

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildMemberPermissions(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Add Guild Member

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `AddMemberBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\AddMemberBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->addGuildMember(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  params: AddMemberBuilder::new()->accessToken('USER_ACCESS_TOKEN')->nick('Alice')
)->wait();

print_r($result);
```

### Modify Guild Member

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `MemberBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\MemberBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildMember(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  params: MemberBuilder::new()->nick('Alice')
)->wait();

print_r($result);
```

### Modify Current Member

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `CurrentMemberBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\CurrentMemberBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyCurrentMember(
  guild_id: 'GUILD_ID',
  params: CurrentMemberBuilder::new()->nick('Bot nickname')
)->wait();

print_r($result);
```

### Add Guild Member Role

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `role_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->addGuildMemberRole(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  role_id: 'ROLE_ID'
)->wait();

print_r($result);
```

### Remove Guild Member Role

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `role_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->removeGuildMemberRole(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  role_id: 'ROLE_ID'
)->wait();

print_r($result);
```

### Remove Guild Member

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->removeGuildMember(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Get Guild Bans

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `ListBansBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ListBansBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildBans(
  guild_id: 'GUILD_ID',
  params: ListBansBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### Get Guild Ban

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildBan(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Create Guild Ban

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `array\|int` | `[]` |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->createGuildBan(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  params: ['delete_message_seconds' => 3600]
)->wait();

print_r($result);
```

### Remove Guild Ban

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->removeGuildBan(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Bulk Guild Ban

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `BulkBanBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\BulkBanBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->bulkGuildBan(
  guild_id: 'GUILD_ID',
  params: BulkBanBuilder::new()->userIds('USER_ID_1', 'USER_ID_2')->deleteMessageSeconds(0)
)->wait();

print_r($result);
```

### Get Guild Roles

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

$result = $api->guild->getGuildRoles(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Role

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `role_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildRole(guild_id: 'GUILD_ID', role_id: 'ROLE_ID')->wait();

print_r($result);
```

### Get Guild Role Permissions

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `role_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildRolePermissions(guild_id: 'GUILD_ID', role_id: 'ROLE_ID')->wait();

print_r($result);
```

### Get Guild Role Member Counts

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

$result = $api->guild->getGuildRoleMemberCounts(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Create Guild Role

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `RoleBuilder\|array` | `[]` |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\RoleBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->createGuildRole(
  guild_id: 'GUILD_ID',
  params: RoleBuilder::new()->name('Member')->mentionable(false)
)->wait();

print_r($result);
```

### Modify Guild Role Positions

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `RolePositionsBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\RolePositionsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildRolePositions(
  guild_id: 'GUILD_ID',
  params: RolePositionsBuilder::new()->add('ROLE_ID', 1)
)->wait();

print_r($result);
```

### Modify Guild Role

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `role_id` | `string` | Required |
| `params` | `RoleBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\RoleBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildRole(
  guild_id: 'GUILD_ID',
  role_id: 'ROLE_ID',
  params: RoleBuilder::new()->name('Updated role')
)->wait();

print_r($result);
```

### Delete Guild Role

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `role_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->deleteGuildRole(guild_id: 'GUILD_ID', role_id: 'ROLE_ID')->wait();

print_r($result);
```

### Get Guild Prune Count

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `PruneBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\PruneBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildPruneCount(
  guild_id: 'GUILD_ID',
  params: PruneBuilder::new()->days(7)
)->wait();

print_r($result);
```

### Begin Guild Prune

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `PruneBuilder\|array` | `[]` |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\PruneBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->beginGuildPrune(
  guild_id: 'GUILD_ID',
  params: PruneBuilder::new()->days(7)->computePruneCount()
)->wait();

print_r($result);
```

### Get Guild Voice Regions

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

$result = $api->guild->getGuildVoiceRegions(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Invites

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

$result = $api->guild->getGuildInvites(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Integrations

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

$result = $api->guild->getGuildIntegrations(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Delete Guild Integration

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `integration_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->deleteGuildIntegration(
  guild_id: 'GUILD_ID',
  integration_id: 'INTEGRATION_ID'
)->wait();

print_r($result);
```

### Get Guild Widget Settings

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

$result = $api->guild->getGuildWidgetSettings(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Modify Guild Widget

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `WidgetBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\WidgetBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildWidget(
  guild_id: 'GUILD_ID',
  params: WidgetBuilder::new()->enabled()->channelId('CHANNEL_ID')
)->wait();

print_r($result);
```

### Get Guild Widget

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

$result = $api->guild->getGuildWidget(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Vanity URL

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

$result = $api->guild->getGuildVanityURL(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Guild Widget Image

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `GuildWidgetStyle\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Enums\GuildWidgetStyle;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildWidgetImage(
  guild_id: 'GUILD_ID',
  params: GuildWidgetStyle::SHIELD
)->wait();

print_r($result);
```

### Get Guild Welcome Screen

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

$result = $api->guild->getGuildWelcomeScreen(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Modify Guild Welcome Screen

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `WelcomeScreenBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\WelcomeScreenBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildWelcomeScreen(
  guild_id: 'GUILD_ID',
  params: WelcomeScreenBuilder::new()->description('Welcome to our server!')
)->wait();

print_r($result);
```

### Get Guild Onboarding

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

$result = $api->guild->getGuildOnboarding(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Modify Guild Onboarding

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `OnboardingBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\OnboardingBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildOnboarding(
  guild_id: 'GUILD_ID',
  params: OnboardingBuilder::new()->enabled(false)
)->wait();

print_r($result);
```

### Modify Guild Incident Actions

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `IncidentActionsBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\IncidentActionsBuilder;
use Carbon\Carbon;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildIncidentActions(
  guild_id: 'GUILD_ID',
  params: IncidentActionsBuilder::new()->invitesDisabledUntil(Carbon::now()->addHours(1))
)->wait();

print_r($result);
```

### Get Current User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getCurrentUserVoiceState(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `ttl` | `int` | `0` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getUserVoiceState(guild_id: 'GUILD_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Modify Current User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `VoiceStateBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Voice\VoiceStateBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyCurrentUserVoiceState(
  guild_id: 'GUILD_ID',
  params: VoiceStateBuilder::new()->channelId('STAGE_CHANNEL_ID')->suppress(false)
)->wait();

print_r($result);
```

### Modify User Voice State

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `VoiceStateBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Voice\VoiceStateBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyUserVoiceState(
  guild_id: 'GUILD_ID',
  user_id: 'USER_ID',
  params: VoiceStateBuilder::new()->channelId('STAGE_CHANNEL_ID')->suppress(false)
)->wait();

print_r($result);
```

### List Scheduled Events For Guild

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `array\|bool` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->listScheduledEventsForGuild(
  guild_id: 'GUILD_ID',
  params: ['with_user_count' => true]
)->wait();

print_r($result);
```

### Create Guild Scheduled Event

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `ScheduledEventBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ScheduledEventBuilder;
use DiscordWrapper\Enums\GuildScheduledEventEntityType;
use DiscordWrapper\Enums\GuildScheduledEventPrivacyLevel;
use Carbon\Carbon;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->createGuildScheduledEvent(
  guild_id: 'GUILD_ID',
  params: ScheduledEventBuilder::new()
    ->name('Community event')
    ->entityType(GuildScheduledEventEntityType::VOICE)
    ->channelId('VOICE_CHANNEL_ID')
    ->privacyLevel(GuildScheduledEventPrivacyLevel::GUILD_ONLY)
    ->scheduledStartTime(Carbon::now()->addDay())
)->wait();

print_r($result);
```

### Get Guild Scheduled Event

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `event_id` | `string` | Required |
| `params` | `array\|bool` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildScheduledEvent(
  guild_id: 'GUILD_ID',
  event_id: 'EVENT_ID',
  params: ['with_user_count' => true]
)->wait();

print_r($result);
```

### Modify Guild Scheduled Event

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `event_id` | `string` | Required |
| `params` | `ScheduledEventBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ScheduledEventBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildScheduledEvent(
  guild_id: 'GUILD_ID',
  event_id: 'EVENT_ID',
  params: ScheduledEventBuilder::new()->name('Updated event')
)->wait();

print_r($result);
```

### Delete Guild Scheduled Event

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `event_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->deleteGuildScheduledEvent(
  guild_id: 'GUILD_ID',
  event_id: 'EVENT_ID'
)->wait();

print_r($result);
```

### Get Guild Scheduled Event Users

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `event_id` | `string` | Required |
| `params` | `ScheduledEventUsersBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\ScheduledEventUsersBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildScheduledEventUsers(
  guild_id: 'GUILD_ID',
  event_id: 'EVENT_ID',
  params: ScheduledEventUsersBuilder::new()->limit(25)->withMember()
)->wait();

print_r($result);
```

### Get Guild Template

#### Properties

| property | type | default |
|----------|------|---------|
| `code` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->getGuildTemplate(code: 'CODE')->wait();

print_r($result);
```

### Get Guild Templates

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

$result = $api->guild->getGuildTemplates(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Create Guild Template

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `TemplateBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\TemplateBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->createGuildTemplate(
  guild_id: 'GUILD_ID',
  params: TemplateBuilder::new()->name('Example template')->description('Community server')
)->wait();

print_r($result);
```

### Sync Guild Template

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `code` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->syncGuildTemplate(guild_id: 'GUILD_ID', code: 'CODE')->wait();

print_r($result);
```

### Modify Guild Template

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `code` | `string` | Required |
| `params` | `TemplateBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Guild\TemplateBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->modifyGuildTemplate(
  guild_id: 'GUILD_ID',
  code: 'CODE',
  params: TemplateBuilder::new()->name('Updated template')
)->wait();

print_r($result);
```

### Delete Guild Template

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `code` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->guild->deleteGuildTemplate(guild_id: 'GUILD_ID', code: 'CODE')->wait();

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

$result = $api->guild->searchGuildMessages(
  guild_id: 'GUILD_ID',
  params: MessageSearchBuilder::new()->content('hello')->limit(25)
)->wait();

print_r($result);
```

