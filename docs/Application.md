### Get Current Application

#### Properties

| property | type | default |
|----------|------|---------|
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->getCurrentApplication()->wait();

print_r($result);
```

### Edit Current Application

#### Properties

| property | type | default |
|----------|------|---------|
| `params` | `ApplicationBuilder\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Apps\ApplicationBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->editCurrentApplication(
  params: ApplicationBuilder::new()->description('Example application')
)->wait();

print_r($result);
```

### Get Application Activity Instance

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `instance_id` | `string` | Required |
| `ttl` | `int` | `60` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->getApplicationActivityInstance(
  application_id: 'APPLICATION_ID',
  instance_id: 'INSTANCE_ID'
)->wait();

print_r($result);
```

### Get Application Role Connection Metadata Records

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->getApplicationRoleConnectionMetadataRecords(
  application_id: 'APPLICATION_ID'
)->wait();

print_r($result);
```

### Update Application Role Connection Metadata Records

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `params` | `RoleConnectionMetadataBuilder\|array` | Required |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Apps\RoleConnectionMetadataBuilder;
use DiscordWrapper\Enums\ApplicationRoleConnectionMetadataType;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->updateApplicationRoleConnectionMetadataRecords(
  application_id: 'APPLICATION_ID',
  params: RoleConnectionMetadataBuilder::new()
    ->add(ApplicationRoleConnectionMetadataType::INTEGER_GREATER_THAN_OR_EQUAL, 'level', 'Level', 'Required level')
)->wait();

print_r($result);
```

### Update Application Identity Profile

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `user_id` | `string` | Required |
| `provider_issued_user_id` | `string` | Required |
| `params` | `IdentityProfileBuilder\|array` | `[]` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;
use DiscordWrapper\Builder\Apps\IdentityProfileBuilder;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->updateApplicationIdentityProfile(
  application_id: 'APPLICATION_ID',
  user_id: 'USER_ID',
  provider_issued_user_id: 'PROVIDER_ISSUED_USER_ID',
  params: IdentityProfileBuilder::new()->username('Player')->rankName('Gold')
)->wait();

print_r($result);
```

### Get Application Identity Profile

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `user_id` | `string` | Required |
| `provider_issued_user_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->getApplicationIdentityProfile(
  application_id: 'APPLICATION_ID',
  user_id: 'USER_ID',
  provider_issued_user_id: 'PROVIDER_ISSUED_USER_ID'
)->wait();

print_r($result);
```

### Get Application Identities By User Id

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `user_id` | `string` | Required |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->getApplicationIdentitiesByUserId(
  application_id: 'APPLICATION_ID',
  user_id: 'USER_ID'
)->wait();

print_r($result);
```

### Get Application Identities By External Id

#### Properties

| property | type | default |
|----------|------|---------|
| `application_id` | `string` | Required |
| `provider_type` | `string` | Required |
| `provider_issued_user_id` | `string` | Required |
| `provider_id` | `?string` | `null` |
| `ttl` | `int` | `600` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->getApplicationIdentitiesByExternalId(
  application_id: 'APPLICATION_ID',
  provider_type: 'PROVIDER_TYPE',
  provider_issued_user_id: 'PROVIDER_ISSUED_USER_ID'
)->wait();

print_r($result);
```

### Delete Application Identity

#### Properties

| property | type | default |
|----------|------|---------|
| `user_id` | `string` | Required |
| `application_id` | `string` | Required |
| `provider_type` | `string` | Required |
| `provider_issued_user_id` | `string` | Required |
| `provider_id` | `?string` | `null` |

#### How to use

```php
<?php

require 'vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

$api = new DiscordWrapper(token: 'BOT_TOKEN');

$result = $api->apps->deleteApplicationIdentity(
  user_id: 'USER_ID',
  application_id: 'APPLICATION_ID',
  provider_type: 'PROVIDER_TYPE',
  provider_issued_user_id: 'PROVIDER_ISSUED_USER_ID'
)->wait();

print_r($result);
```

