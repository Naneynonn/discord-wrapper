### Get Channel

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

$result = $api->channel->getChannel(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Modify Channel

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ChannelBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ChannelBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->modifyChannel(
  channel_id: 'CHANNEL_ID',
  params: ChannelBuilder::new()->name('general')->topic('General discussion')
)->wait();

print_r($result);
```

### Get Channel Member Permissions

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `array\|bool` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->getChannelMemberPermissions(
  channel_id: 'CHANNEL_ID',
  user_id: 'USER_ID',
  params: ['implicit' => true]
)->wait();

print_r($result);
```

### Get Channel Role Permissions

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `role_id` | `string` | Required |
| `params` | `array\|bool` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->getChannelRolePermissions(
  channel_id: 'CHANNEL_ID',
  role_id: 'ROLE_ID',
  params: ['implicit' => true]
)->wait();

print_r($result);
```

### Set Voice Channel Status

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `status` | `?string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->setVoiceChannelStatus(channel_id: 'CHANNEL_ID', status: 'STATUS')->wait();

print_r($result);
```

### Delete Channel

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

$result = $api->channel->deleteChannel(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Close Channel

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

$result = $api->channel->closeChannel(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Edit Channel Permissions

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `overwrite_id` | `string` | Required |
| `params` | `PermissionOverwriteBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\PermissionOverwriteBuilder;
use DiscordWrapper\Enums\OverwriteType;
use DiscordWrapper\Enums\Permission;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->editChannelPermissions(
  channel_id: 'CHANNEL_ID',
  overwrite_id: 'OVERWRITE_ID',
  params: PermissionOverwriteBuilder::new()
    ->type(OverwriteType::ROLE)
    ->allow(Permission::VIEW_CHANNEL, Permission::SEND_MESSAGES)
)->wait();

print_r($result);
```

### Get Channel Invites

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

$result = $api->channel->getChannelInvites(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Create Channel Invite

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `InviteBuilder\|array` | `[]` |
| `reason` | `?string` | `null` |
| `multipart` | `bool` | `false` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\InviteBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->createChannelInvite(
  channel_id: 'CHANNEL_ID',
  params: InviteBuilder::new()->maxAge(3600)->maxUses(10)
)->wait();

print_r($result);
```

### Delete Channel Permission

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `overwrite_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->deleteChannelPermission(
  channel_id: 'CHANNEL_ID',
  overwrite_id: 'OVERWRITE_ID'
)->wait();

print_r($result);
```

### Follow Announcement Channel

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `array\|string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->followAnnouncementChannel(
  channel_id: 'CHANNEL_ID',
  params: ['webhook_channel_id' => 'TARGET_CHANNEL_ID']
)->wait();

print_r($result);
```

### Trigger Typing Indicator

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->triggerTypingIndicator(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Group DM Add Recipient

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `GroupDMRecipientBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\GroupDMRecipientBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->groupDMAddRecipient(
  channel_id: 'CHANNEL_ID',
  user_id: 'USER_ID',
  params: GroupDMRecipientBuilder::new()->accessToken('USER_ACCESS_TOKEN')->nick('Example user')
)->wait();

print_r($result);
```

### Group DM Remove Recipient

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->groupDMRemoveRecipient(
  channel_id: 'CHANNEL_ID',
  user_id: 'USER_ID'
)->wait();

print_r($result);
```

### Start Thread From Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `message_id` | `string` | Required |
| `params` | `ThreadFromMessageBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ThreadFromMessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->startThreadFromMessage(
  channel_id: 'CHANNEL_ID',
  message_id: 'MESSAGE_ID',
  params: ThreadFromMessageBuilder::new()->name('Discussion')
)->wait();

print_r($result);
```

### Start Thread Without Message

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ThreadWithoutMessageBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ThreadWithoutMessageBuilder;
use DiscordWrapper\Enums\ChannelType;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->startThreadWithoutMessage(
  channel_id: 'CHANNEL_ID',
  params: ThreadWithoutMessageBuilder::new()->name('Discussion')->type(ChannelType::PUBLIC_THREAD)
)->wait();

print_r($result);
```

### Start Thread In Forum Or Media Channel

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ForumThreadBuilder\|array` | Required |
| `reason` | `?string` | `null` |
| `multipart` | `bool` | `false` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ForumThreadBuilder;
use DiscordWrapper\Builder\MessageBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->startThreadInForumOrMediaChannel(
  channel_id: 'CHANNEL_ID',
  params: ForumThreadBuilder::new()
    ->name('Discussion')
    ->message(MessageBuilder::new()->content('Hello!'))
)->wait();

print_r($result);
```

### Join Thread

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->joinThread(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Add Thread Member

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->addThreadMember(channel_id: 'CHANNEL_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Leave Thread

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->leaveThread(channel_id: 'CHANNEL_ID')->wait();

print_r($result);
```

### Remove Thread Member

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `user_id` | `string` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->removeThreadMember(channel_id: 'CHANNEL_ID', user_id: 'USER_ID')->wait();

print_r($result);
```

### Get Thread Member

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `user_id` | `string` | Required |
| `params` | `array\|bool` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->getThreadMember(
  channel_id: 'CHANNEL_ID',
  user_id: 'USER_ID',
  params: ['with_member' => true]
)->wait();

print_r($result);
```

### List Thread Members

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ThreadMembersBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ThreadMembersBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->listThreadMembers(
  channel_id: 'CHANNEL_ID',
  params: ThreadMembersBuilder::new()->withMember()->limit(25)
)->wait();

print_r($result);
```

### List Public Archived Threads

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ArchivedThreadsBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ArchivedThreadsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->listPublicArchivedThreads(
  channel_id: 'CHANNEL_ID',
  params: ArchivedThreadsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### List Private Archived Threads

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `ArchivedThreadsBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\ArchivedThreadsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->listPrivateArchivedThreads(
  channel_id: 'CHANNEL_ID',
  params: ArchivedThreadsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

### List Joined Private Archived Threads

#### Properties

| property | type | default |
|----------|------|---------|
| `channel_id` | `string` | Required |
| `params` | `JoinedArchivedThreadsBuilder\|array` | `[]` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Channel\JoinedArchivedThreadsBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->channel->listJoinedPrivateArchivedThreads(
  channel_id: 'CHANNEL_ID',
  params: JoinedArchivedThreadsBuilder::new()->limit(25)
)->wait();

print_r($result);
```

