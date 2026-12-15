### List Auto Moderation Rules For Guild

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

$result = $api->automod->listAutoModerationRulesForGuild(guild_id: 'GUILD_ID')->wait();

print_r($result);
```

### Get Auto Moderation Rule

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `rule_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->automod->getAutoModerationRule(guild_id: 'GUILD_ID', rule_id: 'RULE_ID')->wait();

print_r($result);
```

### Create Auto Moderation Rule

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `params` | `RuleBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Automod\RuleBuilder;
use DiscordWrapper\Enums\AutoModerationRuleEventType;
use DiscordWrapper\Enums\AutoModerationRuleTriggerType;
use DiscordWrapper\Builder\Automod\TriggerMetadataBuilder;
use DiscordWrapper\Builder\Automod\ActionBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->automod->createAutoModerationRule(
  guild_id: 'GUILD_ID',
  params: RuleBuilder::new()
    ->name('Blocked words')
    ->eventType(AutoModerationRuleEventType::MESSAGE_SEND)
    ->triggerType(AutoModerationRuleTriggerType::KEYWORD)
    ->triggerMetadata(TriggerMetadataBuilder::new()->keywordFilter('spam'))
    ->addAction(ActionBuilder::new()->blockMessage())
    ->enabled()
)->wait();

print_r($result);
```

### Modify Auto Moderation Rule

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `rule_id` | `string` | Required |
| `params` | `RuleBuilder\|array` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Automod\RuleBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->automod->modifyAutoModerationRule(
  guild_id: 'GUILD_ID',
  rule_id: 'RULE_ID',
  params: RuleBuilder::new()->name('Updated rule')->enabled()
)->wait();

print_r($result);
```

### Delete Auto Moderation Rule

#### Properties

| property | type | default |
|----------|------|---------|
| `guild_id` | `string` | Required |
| `rule_id` | `string` | Required |
| `reason` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->automod->deleteAutoModerationRule(guild_id: 'GUILD_ID', rule_id: 'RULE_ID')->wait();

print_r($result);
```

