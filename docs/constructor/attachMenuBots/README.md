[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / attachMenuBots

# attachMenuBots

Represents a list of bot mini apps that can be launched from the attachment menu

```tl
attachMenuBots#3c4301c0 hash:long bots:Vector<AttachMenuBot> users:Vector<User> = AttachMenuBots;
```

* ID : `#3c4301c0`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/attachMenuBots/](https://tl.liveproto.dev/constructor/attachMenuBots/)
* Telegram docs : [core.telegram.org/constructor/attachMenuBots](https://core.telegram.org/constructor/attachMenuBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `bots` | `Vector<`[`AttachMenuBot`](../../type/AttachMenuBot/README.md)`>` | Required | List of bot mini apps that can be launched from the attachment menu |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about related users/bots |

## Type

[`AttachMenuBots`](../../type/AttachMenuBots/README.md)

Other constructors of this type : [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md)

## Related

[`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBotIcon`](../../constructor/attachMenuBotIcon/README.md) , [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md) , [`updateAttachMenuBots`](../../constructor/updateAttachMenuBots/README.md) , [`attachMenuBotIconColor`](../../constructor/attachMenuBotIconColor/README.md) , [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) , [`attachMenuPeerTypeBotPM`](../../constructor/attachMenuPeerTypeBotPM/README.md) , [`attachMenuPeerTypeSameBotPM`](../../constructor/attachMenuPeerTypeSameBotPM/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
