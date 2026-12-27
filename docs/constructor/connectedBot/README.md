[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / connectedBot

# connectedBot

Contains info about a connected business bot

```tl
connectedBot#33ed001 flags:# bot_id:long recipients:BusinessBotRecipients rights:BusinessBotRights device:flags.0?string date:flags.1?int location:flags.2?string = ConnectedBot;
```

* ID : `#033ed001`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/connectedBot/](https://tl.liveproto.dev/constructor/connectedBot/)
* Telegram docs : [core.telegram.org/constructor/connectedBot](https://core.telegram.org/constructor/connectedBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot_id` | `long` | Required | ID of the connected bot |
| `recipients` | [`BusinessBotRecipients`](../../type/BusinessBotRecipients/README.md) | Required | Specifies the private chats that a connected business bot may receive messages and interact with |
| `rights` | [`BusinessBotRights`](../../type/BusinessBotRights/README.md) | Required | Business bot rights |
| `device` | `string` | Optional `flags.0` |  |
| `date` | `int` | Optional `flags.1` |  |
| `location` | `string` | Optional `flags.2` |  |

## Type

[`ConnectedBot`](../../type/ConnectedBot/README.md)

## Related

[`connectedBotStarRef`](../../constructor/connectedBotStarRef/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`botVerification`](../../constructor/botVerification/README.md) , [`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Changed
* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Added
