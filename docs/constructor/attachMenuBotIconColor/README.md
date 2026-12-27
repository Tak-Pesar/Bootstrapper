[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / attachMenuBotIconColor

# attachMenuBotIconColor

Represents an attachment menu icon color for bot mini apps

```tl
attachMenuBotIconColor#4576f3f0 name:string color:int = AttachMenuBotIconColor;
```

* ID : `#4576f3f0`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/attachMenuBotIconColor/](https://tl.liveproto.dev/constructor/attachMenuBotIconColor/)
* Telegram docs : [core.telegram.org/constructor/attachMenuBotIconColor](https://core.telegram.org/constructor/attachMenuBotIconColor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `name` | `string` | Required | One of the following values: light\_icon - Color of the attachment menu icon (light mode) light\_text - Color of the attachment menu label, once selected (light mode) dark\_icon - Color of the attachment menu icon (dark mode) dark\_text - Color of the attachment menu label, once selected (dark mode) |
| `color` | `int` | Required | Color in RGB24 format |

## Type

[`AttachMenuBotIconColor`](../../type/AttachMenuBotIconColor/README.md)

## Related

[`attachMenuBotIcon`](../../constructor/attachMenuBotIcon/README.md) , [`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md) , [`updateAttachMenuBots`](../../constructor/updateAttachMenuBots/README.md) , [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) , [`attachMenuPeerTypeBotPM`](../../constructor/attachMenuPeerTypeBotPM/README.md) , [`attachMenuPeerTypeSameBotPM`](../../constructor/attachMenuPeerTypeSameBotPM/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
