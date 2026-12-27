[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botVerification

# botVerification

Describes a bot verification icon

```tl
botVerification#f72e0ed9 bot_id:long icon:long description:TextWithEntities = BotVerification;
```

* ID : `#f72e0ed9`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botVerification/](https://tl.liveproto.dev/constructor/botVerification/)
* Telegram docs : [core.telegram.org/constructor/botVerification](https://core.telegram.org/constructor/botVerification)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | `long` | Required | ID of the bot that verified this peer |
| `icon` | `long` | Required | Verification icon |
| `description` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Verification description |

## Type

[`BotVerification`](../../type/BotVerification/README.md)

## Related

[`botApp`](../../constructor/botApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md) , [`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
