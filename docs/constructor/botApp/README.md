[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botApp

# botApp

Contains information about a direct link Mini App

```tl
botApp#95fcd1d6 flags:# id:long access_hash:long short_name:string title:string description:string photo:Photo document:flags.0?Document hash:long = BotApp;
```

* ID : `#95fcd1d6`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botApp/](https://tl.liveproto.dev/constructor/botApp/)
* Telegram docs : [core.telegram.org/constructor/botApp](https://core.telegram.org/constructor/botApp)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `long` | Required | bot mini app ID |
| `access_hash` | `long` | Required | bot mini app access hash |
| `short_name` | `string` | Required | bot mini app short name, used to generate Direct Mini App deep links |
| `title` | `string` | Required | bot mini app title |
| `description` | `string` | Required | bot mini app description |
| `photo` | [`Photo`](../../type/Photo/README.md) | Required | bot mini app photo |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.0` | bot mini app animation |
| `hash` | `long` | Required | Hash to pass to [messages.getBotApp](../../method/messages.getBotApp/README.md), to avoid refetching bot app info if it hasn't changed |

## Type

[`BotApp`](../../type/BotApp/README.md)

Other constructors of this type : [`botAppNotModified`](../../constructor/botAppNotModified/README.md)

## Related

[`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botAppNotModified`](../../constructor/botAppNotModified/README.md) , [`inputBotAppID`](../../constructor/inputBotAppID/README.md) , [`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) , [`topPeerCategoryBotsApp`](../../constructor/topPeerCategoryBotsApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`botVerification`](../../constructor/botVerification/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
