[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / setBotInfo

# bots.setBotInfo

Set localized name, about text and description of a bot (or of the current account, if called by a bot)

```tl
bots.setBotInfo#10cf3123 flags:# bot:flags.2?InputUser lang_code:string name:flags.3?string about:flags.0?string description:flags.1?string = Bool;
```

* ID : `#10cf3123`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.setBotInfo/](https://tl.liveproto.dev/method/bots.setBotInfo/)
* Telegram docs : [core.telegram.org/method/bots.setBotInfo](https://core.telegram.org/method/bots.setBotInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.2` | If called by a user, must contain the peer of a bot we own |
| `lang_code` | `string` | Required | Language code, if left empty update the fallback about text and description |
| `name` | `string` | Optional `flags.3` | New bot name |
| `about` | `string` | Optional `flags.0` | New about text |
| `description` | `string` | Optional `flags.1` | New description |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `USER_BOT_INVALID` | User accounts must provide the bot method parameter when calling this method. If there is no such method parameter, this method can only be invoked by bot accounts |

## Related

[`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.setBotBroadcastDefaultAdminRights`](../../method/bots.setBotBroadcastDefaultAdminRights/README.md) , [`bots.setBotGroupDefaultAdminRights`](../../method/bots.setBotGroupDefaultAdminRights/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Added
