[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / attachMenuBotIcon

# attachMenuBotIcon

Represents an attachment menu icon for bot mini apps

```tl
attachMenuBotIcon#b2a7386b flags:# name:string icon:Document colors:flags.0?Vector<AttachMenuBotIconColor> = AttachMenuBotIcon;
```

* ID : `#b2a7386b`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/attachMenuBotIcon/](https://tl.liveproto.dev/constructor/attachMenuBotIcon/)
* Telegram docs : [core.telegram.org/constructor/attachMenuBotIcon](https://core.telegram.org/constructor/attachMenuBotIcon)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `name` | `string` | Required | One of the following values: note that animated icons must be played when the user clicks on the button, activating the bot mini app. default\_static - Default attachment menu icon in SVG format placeholder\_static - Default placeholder for opened Web Apps in SVG format ios\_static - Attachment menu icon in SVG format for the official iOS app ios\_animated - Animated attachment menu icon in TGS format for the official iOS app android\_animated - Animated attachment menu icon in TGS format for the official Android app macos\_animated - Animated attachment menu icon in TGS format for the official native Mac OS app ios\_side\_menu\_static - Side menu icon in PNG format for the official iOS app android\_side\_menu\_static - Side menu icon in SVG format for the official android app macos\_side\_menu\_static - Side menu icon in PNG format for the official native Mac OS app |
| `icon` | [`Document`](../../type/Document/README.md) | Required | The actual icon file |
| `colors` | `Vector<`[`AttachMenuBotIconColor`](../../type/AttachMenuBotIconColor/README.md)`>` | Optional `flags.0` | Attachment menu icon colors |

## Type

[`AttachMenuBotIcon`](../../type/AttachMenuBotIcon/README.md)

## Related

[`attachMenuBotIconColor`](../../constructor/attachMenuBotIconColor/README.md) , [`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md) , [`updateAttachMenuBots`](../../constructor/updateAttachMenuBots/README.md) , [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) , [`attachMenuPeerTypeBotPM`](../../constructor/attachMenuPeerTypeBotPM/README.md) , [`attachMenuPeerTypeSameBotPM`](../../constructor/attachMenuPeerTypeSameBotPM/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
