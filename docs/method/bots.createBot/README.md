[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / createBot

# bots.createBot

Create a managed bot owned by the current user and controlled by the specified manager bot

```tl
bots.createBot#e5b17f2b flags:# via_deeplink:flags.0?true name:string username:string manager_id:InputUser = User;
```

* ID : `#e5b17f2b`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.createBot/](https://tl.liveproto.dev/method/bots.createBot/)
* Telegram docs : [core.telegram.org/method/bots.createBot](https://core.telegram.org/method/bots.createBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `via_deeplink` | `true` | Flag `flags.0` | Set only if the creation prompt was opened from a managed bot creation request deep link |
| `name` | `string` | Required | Display name of the bot, 1–64 characters |
| `username` | `string` | Required | Username for the bot, as validated by [bots.checkUsername](../../method/bots.checkUsername/README.md) |
| `manager_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The manager bot that will control the created bot; must have the user.bot\_can\_manage\_bots flag set |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_CREATE_LIMIT_EXCEEDED` | The current user already owns the maximum allowed number of owned bots, as specified by bots\_create\_limit\_default and bots\_create\_limit\_premium ; if the current user doesn't have Telegram Premium, upgrading to Premium will allow them to create more bots |
| 400 | `MANAGER_INVALID` | The specified manager bot is invalid |
| 400 | `MANAGER_PERMISSION_MISSING` | The specified manager bot does not have the user.bot\_can\_manage\_bots flag set |
| 400 | `NAME_INVALID` | The specified bot name is invalid |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USERNAME_SUFFIX_MISSING` | The required bot suffix is missing from the passed username |

## Related

[`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
