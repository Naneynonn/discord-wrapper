<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use DiscordWrapper\DiscordWrapper;

final class MarkdownGeneratorForCurrentClass
{
  private readonly ReflectionClass $reflectionClass;
  private string $markdown = '';

  /**
   * @param class-string $className
   * @param array<string, array<string, string>> $examples PHP expressions by method and parameter.
   */
  public function __construct(string $className, private readonly array $examples = [])
  {
    $this->reflectionClass = new ReflectionClass($className);
  }

  public function generate(): string
  {
    $this->markdown = '';

    foreach ($this->reflectionClass->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
      if ($method->isConstructor() || $method->isStatic() || $method->getDeclaringClass()->getName() !== $this->reflectionClass->getName()) {
        continue;
      }

      $this->addTitle($method);
      $this->addProperties($method);
      $this->addHowToUse($method);
    }

    return $this->markdown;
  }

  private function addTitle(ReflectionMethod $method): void
  {
    $this->markdown .= '### ' . $this->splitCamelCase($method->getName()) . "\n\n";
  }

  private function addProperties(ReflectionMethod $method): void
  {
    $this->markdown .= "#### Properties\n\n";

    if ($method->getNumberOfParameters() === 0) {
      $this->markdown .= "No parameters.\n\n";
      return;
    }

    $this->markdown .= "| property | type | default |\n";
    $this->markdown .= "|----------|------|---------|\n";

    foreach ($method->getParameters() as $param) {
      $name = $param->getName();
      $type = str_replace('|', '\\|', $this->formatType($param->getType()));
      $default = $param->isDefaultValueAvailable()
        ? '`' . $this->exportValue($param->getDefaultValue()) . '`'
        : 'Required';

      $this->markdown .= "| `$name` | `$type` | $default |\n";
    }

    $this->markdown .= "\n";
  }

  private function addHowToUse(ReflectionMethod $method): void
  {
    $resource = strtolower($this->reflectionClass->getShortName());
    $methodName = $method->getName();
    $imports = [DiscordWrapper::class];
    $parameters = [];
    $needsPayload = false;

    foreach ($method->getParameters() as $param) {
      $name = $param->getName();
      $builder = $this->findBuilder($param->getType());
      $example = $this->examples[$methodName][$name] ?? null;

      if ($example !== null) {
        $example = $this->importExampleClasses($example, $imports);
      }

      if ($builder !== null) {
        $imports[] = $builder;
        $value = $example ?? $this->shortName($builder) . '::new()';

        if ($example === null && !$param->isOptional()) {
          $value .= ' /* Configure required fields. */';
          $needsPayload = true;
        }
      } elseif ($example !== null) {
        $value = $example;
      } elseif ($param->isOptional()) {
        continue;
      } else {
        $value = $this->getParameterValue($param, $imports);

        if ($value === '[]' || $value === '[/* Required fields */]') {
          $value = '[/* Required fields */]';
          $needsPayload = true;
        }
      }

      $parameters[] = "$name: $value";
    }

    $this->markdown .= "#### How to use\n\n```php\n<?php\n\nrequire 'vendor/autoload.php';\n\n";

    foreach (array_unique($imports) as $import) {
      $this->markdown .= "use $import;\n";
    }

    $this->markdown .= "\n\$api = new DiscordWrapper(token: 'BOT_TOKEN');\n\n";
    $call = "\$result = \$api->{$resource}->{$methodName}(";
    $arguments = implode(', ', $parameters);
    $suffix = ')->wait();';

    if (strlen($call . $arguments . $suffix) <= 100 && !str_contains($arguments, "\n")) {
      $this->markdown .= $call . $arguments . $suffix;
    } else {
      $this->markdown .= $call . "\n  " . implode(",\n  ", array_map($this->formatArgument(...), $parameters)) . "\n" . $suffix;
    }

    $this->markdown .= "\n\nprint_r(\$result);\n```\n\n";

    if ($resource === 'sku' && $methodName === 'listSkus') {
      $this->markdown .= "Additional parameters (not guaranteed by the public API).\n\n";
    }

    if (str_contains($arguments, 'file_get_contents(')) {
      $this->markdown .= "Provide the referenced local file before running this example.\n\n";
    }

    if ($needsPayload) {
      $this->markdown .= "Configure the required payload fields before running this example.\n\n";
    }
  }

  private function formatArgument(string $argument): string
  {
    if (strlen($argument) <= 96) {
      return $argument;
    }

    $depth = 0;
    $result = '';

    foreach (array_slice(token_get_all('<?php ' . $argument), 1) as $token) {
      if (is_array($token)) {
        if ($token[0] === T_OBJECT_OPERATOR && $depth === 0) {
          $result .= "\n    ";
        }
        $result .= $token[1];
      } else {
        $depth += match ($token) {
          '(', '[', '{' => 1,
          ')', ']', '}' => -1,
          default => 0,
        };
        $result .= $token;
      }
    }

    return $result;
  }

  private function importExampleClasses(string $example, array &$imports): string
  {
    $tokens = token_get_all('<?php ' . $example);
    $result = '';

    foreach (array_slice($tokens, 1) as $token) {
      if (is_array($token) && $token[0] === T_NAME_FULLY_QUALIFIED) {
        $class = ltrim($token[1], '\\');
        $imports[] = $class;
        $result .= $this->shortName($class);
      } else {
        $result .= is_array($token) ? $token[1] : $token;
      }
    }

    return $result;
  }

  private function findBuilder(?ReflectionType $type): ?string
  {
    $types = $type instanceof ReflectionUnionType ? $type->getTypes() : [$type];

    foreach ($types as $item) {
      if ($item instanceof ReflectionNamedType && str_starts_with($item->getName(), 'DiscordWrapper\\Builder\\')) {
        return $item->getName();
      }
    }

    return null;
  }

  private function getParameterValue(ReflectionParameter $param, array &$imports): string
  {
    $type = $param->getType();

    if ($type instanceof ReflectionUnionType) {
      $types = $type->getTypes();
      $type = array_find($types, static fn(ReflectionType $item): bool => $item instanceof ReflectionNamedType && $item->getName() === 'array') ?? $types[0];
    }

    if (!$type instanceof ReflectionNamedType) {
      return 'null';
    }

    if (!$type->isBuiltin() && enum_exists($type->getName())) {
      $imports[] = $type->getName();
      $case = (new ReflectionEnum($type->getName()))->getCases()[0];
      return $this->shortName($type->getName()) . '::' . $case->getName();
    }

    return match ($type->getName()) {
      'array' => '[]',
      'bool' => 'true',
      'int' => '1',
      'float' => '1.0',
      'string' => var_export(strtoupper($param->getName()), true),
      default => 'null',
    };
  }

  private function formatType(?ReflectionType $type): string
  {
    if ($type instanceof ReflectionUnionType || $type instanceof ReflectionIntersectionType) {
      return implode($type instanceof ReflectionUnionType ? '|' : '&', array_map(
        fn(ReflectionType $item): string => $item instanceof ReflectionIntersectionType
          ? '(' . $this->formatType($item) . ')'
          : ($item instanceof ReflectionNamedType ? $this->shortName($item->getName()) : (string) $item),
        $type->getTypes()
      ));
    }

    if ($type instanceof ReflectionNamedType) {
      $name = $type->getName();
      return ($type->allowsNull() && !in_array($name, ['mixed', 'null'], true) ? '?' : '') . $this->shortName($name);
    }

    return 'mixed';
  }

  private function shortName(string $name): string
  {
    $position = strrpos($name, '\\');
    return $position === false ? $name : substr($name, $position + 1);
  }

  private function exportValue(mixed $value): string
  {
    return $value === [] ? '[]' : ($value === null ? 'null' : var_export($value, true));
  }

  private function splitCamelCase(string $input): string
  {
    return ucwords(preg_replace('/(?<=[a-z0-9])[A-Z]|(?<=[A-Z])[A-Z](?=[a-z])/', ' $0', $input));
  }
}

$directory = __DIR__;

if (!is_dir($directory)) {
  mkdir($directory, 0777, true);
}

$names = [
  'Apps' => 'Application',
  'Audit' => 'Audit-Log',
  'Automod' => 'Auto-Moderation',
  'Sku' => 'SKU',
  'Stage' => 'Stage-Instance',
];

$examples = [
  'Apps' => [
    'editCurrentApplication' => ['params' => '\\DiscordWrapper\\Builder\\Apps\\ApplicationBuilder::new()->description(\'Example application\')'],
    'updateApplicationRoleConnectionMetadataRecords' => ['params' => '\\DiscordWrapper\\Builder\\Apps\\RoleConnectionMetadataBuilder::new()->add(\\DiscordWrapper\\Enums\\ApplicationRoleConnectionMetadataType::INTEGER_GREATER_THAN_OR_EQUAL, \'level\', \'Level\', \'Required level\')'],
    'updateApplicationIdentityProfile' => ['params' => '\\DiscordWrapper\\Builder\\Apps\\IdentityProfileBuilder::new()->username(\'Player\')->rankName(\'Gold\')'],
  ],
  'Audit' => [
    'getGuildAuditLog' => ['params' => '\\DiscordWrapper\\Builder\\Audit\\AuditLogBuilder::new()->limit(25)'],
  ],
  'Automod' => [
    'createAutoModerationRule' => ['params' => '\\DiscordWrapper\\Builder\\Automod\\RuleBuilder::new()->name(\'Blocked words\')->eventType(\\DiscordWrapper\\Enums\\AutoModerationRuleEventType::MESSAGE_SEND)->triggerType(\\DiscordWrapper\\Enums\\AutoModerationRuleTriggerType::KEYWORD)->triggerMetadata(\\DiscordWrapper\\Builder\\Automod\\TriggerMetadataBuilder::new()->keywordFilter(\'spam\'))->addAction(\\DiscordWrapper\\Builder\\Automod\\ActionBuilder::new()->blockMessage())->enabled()'],
    'modifyAutoModerationRule' => ['params' => '\\DiscordWrapper\\Builder\\Automod\\RuleBuilder::new()->name(\'Updated rule\')->enabled()'],
  ],
  'Channel' => [
    'modifyChannel' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ChannelBuilder::new()->name(\'general\')->topic(\'General discussion\')'],
    'getChannelMemberPermissions' => ['params' => '[\'implicit\' => true]'],
    'getChannelRolePermissions' => ['params' => '[\'implicit\' => true]'],
    'editChannelPermissions' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\PermissionOverwriteBuilder::new()->type(\\DiscordWrapper\\Enums\\OverwriteType::ROLE)->allow(\\DiscordWrapper\\Enums\\Permission::VIEW_CHANNEL, \\DiscordWrapper\\Enums\\Permission::SEND_MESSAGES)'],
    'createChannelInvite' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\InviteBuilder::new()->maxAge(3600)->maxUses(10)'],
    'followAnnouncementChannel' => ['params' => '[\'webhook_channel_id\' => \'TARGET_CHANNEL_ID\']'],
    'groupDMAddRecipient' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\GroupDMRecipientBuilder::new()->accessToken(\'USER_ACCESS_TOKEN\')->nick(\'Example user\')'],
    'startThreadFromMessage' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ThreadFromMessageBuilder::new()->name(\'Discussion\')'],
    'startThreadWithoutMessage' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ThreadWithoutMessageBuilder::new()->name(\'Discussion\')->type(\\DiscordWrapper\\Enums\\ChannelType::PUBLIC_THREAD)'],
    'startThreadInForumOrMediaChannel' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ForumThreadBuilder::new()->name(\'Discussion\')->message(\\DiscordWrapper\\Builder\\MessageBuilder::new()->content(\'Hello!\'))'],
    'getThreadMember' => ['params' => '[\'with_member\' => true]'],
    'listThreadMembers' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ThreadMembersBuilder::new()->withMember()->limit(25)'],
    'listPublicArchivedThreads' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ArchivedThreadsBuilder::new()->limit(25)'],
    'listPrivateArchivedThreads' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ArchivedThreadsBuilder::new()->limit(25)'],
    'listJoinedPrivateArchivedThreads' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\JoinedArchivedThreadsBuilder::new()->limit(25)'],
  ],
  'Emoji' => [
    'createGuildEmoji' => ['params' => '\\DiscordWrapper\\Builder\\Emoji\\CreateEmojiBuilder::new()->name(\'example_emoji\')->image(file_get_contents(\'emoji.png\'), \\DiscordWrapper\\Enums\\ImageData::PNG)'],
    'modifyGuildEmoji' => ['params' => '\\DiscordWrapper\\Builder\\Emoji\\ModifyEmojiBuilder::new()->name(\'updated_emoji\')'],
    'createApplicationEmoji' => ['params' => '\\DiscordWrapper\\Builder\\Emoji\\CreateEmojiBuilder::new()->name(\'example_emoji\')->image(file_get_contents(\'emoji.png\'), \\DiscordWrapper\\Enums\\ImageData::PNG)'],
    'modifyApplicationEmoji' => ['params' => '[\'name\' => \'updated_emoji\']'],
  ],
  'Entitlement' => [
    'listEntitlements' => ['params' => '\\DiscordWrapper\\Builder\\Entitlement\\ListEntitlementsBuilder::new()->limit(25)'],
    'createTestEntitlement' => ['params' => '\\DiscordWrapper\\Builder\\Entitlement\\CreateTestEntitlementBuilder::new()->skuId(\'SKU_ID\')->ownerId(\'USER_ID\')->ownerType(\\DiscordWrapper\\Enums\\EntitlementOwnerType::USER)'],
  ],
  'Guild' => [
    'getGuild' => ['params' => '[\'with_counts\' => true]'],
    'modifyGuild' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\GuildBuilder::new()->name(\'Example server\')'],
    'createGuildChannel' => ['params' => '\\DiscordWrapper\\Builder\\Channel\\ChannelBuilder::new()->name(\'general\')->type(\\DiscordWrapper\\Enums\\ChannelType::GUILD_TEXT)'],
    'modifyGuildChannelPositions' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\ChannelPositionsBuilder::new()->add(\'CHANNEL_ID\', 1)'],
    'listGuildMembers' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\ListMembersBuilder::new()->limit(100)'],
    'searchGuildMembers' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\SearchMembersBuilder::new()->query(\'Alice\')->limit(25)'],
    'addGuildMember' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\AddMemberBuilder::new()->accessToken(\'USER_ACCESS_TOKEN\')->nick(\'Alice\')'],
    'modifyGuildMember' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\MemberBuilder::new()->nick(\'Alice\')'],
    'modifyCurrentMember' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\CurrentMemberBuilder::new()->nick(\'Bot nickname\')'],
    'getGuildBans' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\ListBansBuilder::new()->limit(25)'],
    'createGuildBan' => ['params' => '[\'delete_message_seconds\' => 3600]'],
    'bulkGuildBan' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\BulkBanBuilder::new()->userIds(\'USER_ID_1\', \'USER_ID_2\')->deleteMessageSeconds(0)'],
    'createGuildRole' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\RoleBuilder::new()->name(\'Member\')->mentionable(false)'],
    'modifyGuildRolePositions' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\RolePositionsBuilder::new()->add(\'ROLE_ID\', 1)'],
    'modifyGuildRole' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\RoleBuilder::new()->name(\'Updated role\')'],
    'getGuildPruneCount' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\PruneBuilder::new()->days(7)'],
    'beginGuildPrune' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\PruneBuilder::new()->days(7)->computePruneCount()'],
    'modifyGuildWidget' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\WidgetBuilder::new()->enabled()->channelId(\'CHANNEL_ID\')'],
    'getGuildWidgetImage' => ['params' => '\\DiscordWrapper\\Enums\\GuildWidgetStyle::SHIELD'],
    'modifyGuildWelcomeScreen' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\WelcomeScreenBuilder::new()->description(\'Welcome to our server!\')'],
    'modifyGuildOnboarding' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\OnboardingBuilder::new()->enabled(false)'],
    'modifyGuildIncidentActions' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\IncidentActionsBuilder::new()->invitesDisabledUntil(\\Carbon\\Carbon::now()->addHours(1))'],
    'modifyCurrentUserVoiceState' => ['params' => '\\DiscordWrapper\\Builder\\Voice\\VoiceStateBuilder::new()->channelId(\'STAGE_CHANNEL_ID\')->suppress(false)'],
    'modifyUserVoiceState' => ['params' => '\\DiscordWrapper\\Builder\\Voice\\VoiceStateBuilder::new()->channelId(\'STAGE_CHANNEL_ID\')->suppress(false)'],
    'listScheduledEventsForGuild' => ['params' => '[\'with_user_count\' => true]'],
    'createGuildScheduledEvent' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\ScheduledEventBuilder::new()->name(\'Community event\')->entityType(\\DiscordWrapper\\Enums\\GuildScheduledEventEntityType::VOICE)->channelId(\'VOICE_CHANNEL_ID\')->privacyLevel(\\DiscordWrapper\\Enums\\GuildScheduledEventPrivacyLevel::GUILD_ONLY)->scheduledStartTime(\\Carbon\\Carbon::now()->addDay())'],
    'getGuildScheduledEvent' => ['params' => '[\'with_user_count\' => true]'],
    'modifyGuildScheduledEvent' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\ScheduledEventBuilder::new()->name(\'Updated event\')'],
    'getGuildScheduledEventUsers' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\ScheduledEventUsersBuilder::new()->limit(25)->withMember()'],
    'createGuildTemplate' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\TemplateBuilder::new()->name(\'Example template\')->description(\'Community server\')'],
    'modifyGuildTemplate' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\TemplateBuilder::new()->name(\'Updated template\')'],
    'searchGuildMessages' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\MessageSearchBuilder::new()->content(\'hello\')->limit(25)'],
  ],
  'Invite' => [
    'getInvite' => ['params' => '\\DiscordWrapper\\Builder\\Invite\\GetInviteBuilder::new()->withCounts()'],
  ],
  'Lobby' => [
    'createLobby' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\LobbyBuilder::new()->metadata([\'mode\' => \'casual\'])'],
    'createOrJoinLobby' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\CreateOrJoinLobbyBuilder::new()->secret(\'LOBBY_SECRET\')->lobbyMetadata([\'mode\' => \'casual\'])'],
    'modifyLobby' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\LobbyBuilder::new()->metadata([\'mode\' => \'ranked\'])'],
    'addLobbyMember' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\LobbyMemberBuilder::new()->metadata([\'team\' => \'blue\'])'],
    'bulkUpdateLobbyMembers' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\BulkLobbyMembersBuilder::new()->upsert(\'USER_ID\', \\DiscordWrapper\\Builder\\Lobby\\LobbyMemberBuilder::new()->metadata([\'team\' => \'blue\']))'],
    'sendLobbyMessage' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\LobbyMessageBuilder::new()->content(\'Hello!\')'],
    'getLobbyMessages' => ['params' => '[\'limit\' => 25]'],
    'updateLobbyMessageModerationMetadata' => ['params' => '\\DiscordWrapper\\Builder\\Lobby\\ModerationMetadataBuilder::new()->set(\'status\', \'reviewed\')'],
  ],
  'Message' => [
    'getChannelMessages' => ['params' => '\\DiscordWrapper\\Builder\\Message\\GetMessagesBuilder::new()->limit(25)'],
    'searchGuildMessages' => ['params' => '\\DiscordWrapper\\Builder\\Guild\\MessageSearchBuilder::new()->content(\'hello\')->limit(25)'],
    'createMessage' => ['params' => '\\DiscordWrapper\\Builder\\MessageBuilder::new()->content(\'Hello!\')'],
    'getReactions' => ['params' => '\\DiscordWrapper\\Builder\\Message\\GetReactionsBuilder::new()->limit(25)'],
    'editMessage' => ['params' => '\\DiscordWrapper\\Builder\\MessageBuilder::new()->content(\'Updated message\')'],
    'bulkDeleteMessages' => ['params' => '[\'MESSAGE_ID_1\', \'MESSAGE_ID_2\']'],
    'getChannelPins' => ['params' => '\\DiscordWrapper\\Builder\\Message\\GetPinsBuilder::new()->limit(25)'],
  ],
  'Poll' => [
    'getAnswerVoters' => ['params' => '\\DiscordWrapper\\Builder\\Poll\\GetAnswerVotersBuilder::new()->limit(25)'],
  ],
  'Sku' => [
    'listSkus' => ['params' => '\\DiscordWrapper\\Builder\\Sku\\ListSkusBuilder::new()->countryCode(\'US\')->localize()'],
  ],
  'Soundboard' => [
    'sendSoundboardSound' => ['params' => '\\DiscordWrapper\\Builder\\Soundboard\\SendSoundboardSoundBuilder::new()->soundId(\'SOUND_ID\')'],
    'createGuildSoundboardSound' => ['params' => '\\DiscordWrapper\\Builder\\Soundboard\\CreateSoundboardSoundBuilder::new()->name(\'Example sound\')->sound(file_get_contents(\'sound.mp3\'), \\DiscordWrapper\\Enums\\SoundData::MP3)'],
    'modifyGuildSoundboardSound' => ['params' => '\\DiscordWrapper\\Builder\\Soundboard\\ModifySoundboardSoundBuilder::new()->name(\'Updated sound\')->volume(0.5)'],
  ],
  'Stage' => [
    'createStageInstance' => ['params' => '\\DiscordWrapper\\Builder\\Stage\\CreateStageInstanceBuilder::new()->channelId(\'STAGE_CHANNEL_ID\')->topic(\'Community discussion\')'],
    'modifyStageInstance' => ['params' => '\\DiscordWrapper\\Builder\\Stage\\ModifyStageInstanceBuilder::new()->topic(\'Updated topic\')'],
  ],
  'Sticker' => [
    'createGuildSticker' => ['params' => '\\DiscordWrapper\\Builder\\Sticker\\CreateStickerBuilder::new()->name(\'Example sticker\')->description(\'Example sticker\')->tags(\'😀\')->file(\'sticker.png\', file_get_contents(\'sticker.png\'))'],
    'modifyGuildSticker' => ['params' => '\\DiscordWrapper\\Builder\\Sticker\\ModifyStickerBuilder::new()->name(\'Updated sticker\')->description(\'Updated description\')'],
  ],
  'Subscription' => [
    'listSkuSubscriptions' => ['params' => '\\DiscordWrapper\\Builder\\Subscription\\ListSubscriptionsBuilder::new()->userId(\'USER_ID\')->limit(25)'],
  ],
  'User' => [
    'modifyCurrentUser' => ['params' => '\\DiscordWrapper\\Builder\\User\\ModifyCurrentUserBuilder::new()->username(\'ExampleBot\')'],
    'getCurrentUserGuilds' => ['params' => '\\DiscordWrapper\\Builder\\User\\GetCurrentUserGuildsBuilder::new()->limit(25)'],
    'createDM' => ['params' => '[\'recipient_id\' => \'USER_ID\']'],
    'createGroupDM' => ['params' => '\\DiscordWrapper\\Builder\\User\\CreateGroupDMBuilder::new()->accessTokens(\'USER_ACCESS_TOKEN\')'],
    'updateCurrentUserApplicationRoleConnection' => ['params' => '\\DiscordWrapper\\Builder\\User\\ApplicationRoleConnectionBuilder::new()->platformName(\'Example application\')->platformUsername(\'Alice\')'],
  ],
  'Voice' => [
    'modifyCurrentUserVoiceState' => ['params' => '\\DiscordWrapper\\Builder\\Voice\\VoiceStateBuilder::new()->channelId(\'STAGE_CHANNEL_ID\')->suppress(false)'],
    'modifyUserVoiceState' => ['params' => '\\DiscordWrapper\\Builder\\Voice\\VoiceStateBuilder::new()->channelId(\'STAGE_CHANNEL_ID\')->suppress(false)'],
  ],
  'Webhook' => [
    'createWebhook' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookBuilder::new()->name(\'Example webhook\')'],
    'modifyWebhook' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookBuilder::new()->name(\'Updated webhook\')->channelId(\'CHANNEL_ID\')'],
    'modifyWebhookWithToken' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookBuilder::new()->name(\'Updated webhook\')'],
    'executeWebhook' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookMessageBuilder::new()->content(\'Hello!\')->wait()'],
    'executeSlackCompatibleWebhook' => ['params' => '[\'json\' => [\'text\' => \'Hello!\']]'],
    'executeGitHubCompatibleWebhook' => ['params' => '[\'headers\' => [\'X-GitHub-Event\' => \'push\'], \'json\' => json_decode(file_get_contents(\'github-event.json\'), true, flags: JSON_THROW_ON_ERROR)]'],
    'getWebhookMessage' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookMessageQueryBuilder::new()->threadId(\'THREAD_ID\')'],
    'editWebhookMessage' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookMessageBuilder::new()->content(\'Updated message\')'],
    'deleteWebhookMessage' => ['params' => '\\DiscordWrapper\\Builder\\Webhook\\WebhookMessageQueryBuilder::new()->threadId(\'THREAD_ID\')'],
  ],
];

foreach (glob(__DIR__ . '/../src/Rest/*.php') as $file) {
  $name = pathinfo($file, PATHINFO_FILENAME);
  $class = 'DiscordWrapper\\Rest\\' . $name;
  $reflection = new ReflectionClass($class);

  if ($reflection->isAbstract()) {
    continue;
  }

  $generator = new MarkdownGeneratorForCurrentClass($class, examples: $examples[$name] ?? []);
  $filename = $directory . '/' . ($names[$name] ?? $name) . '.md';

  file_put_contents($filename, $generator->generate());
  echo "Generated: $filename\n";
}
