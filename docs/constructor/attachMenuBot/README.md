[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / attachMenuBot

# attachMenuBot

Represents a bot mini app that can be launched from the attachment/side menu

```tl
attachMenuBot#d90d8dfe flags:# inactive:flags.0?true has_settings:flags.1?true request_write_access:flags.2?true show_in_attach_menu:flags.3?true show_in_side_menu:flags.4?true side_menu_disclaimer_needed:flags.5?true bot_id:long short_name:string peer_types:flags.3?Vector<AttachMenuPeerType> icons:Vector<AttachMenuBotIcon> = AttachMenuBot;
```

* ID : `#d90d8dfe`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/attachMenuBot/](https://tl.liveproto.dev/constructor/attachMenuBot/)
* Telegram docs : [core.telegram.org/constructor/attachMenuBot](https://core.telegram.org/constructor/attachMenuBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inactive` | `true` | Flag `flags.0` | If set, before launching the mini app the client should ask the user to add the mini app to the attachment/side menu, and only if the user accepts, after invoking [messages.toggleBotInAttachMenu](../../method/messages.toggleBotInAttachMenu/README.md) the app should be opened |
| `has_settings` | `true` | Flag `flags.1` | Deprecated flag, can be ignored |
| `request_write_access` | `true` | Flag `flags.2` | Whether the bot would like to send messages to the user |
| `show_in_attach_menu` | `true` | Flag `flags.3` | Whether, when installed, an attachment menu entry should be shown for the Mini App |
| `show_in_side_menu` | `true` | Flag `flags.4` | Whether, when installed, an entry in the main view side menu should be shown for the Mini App |
| `side_menu_disclaimer_needed` | `true` | Flag `flags.5` | If inactive if set and the user hasn't previously accepted the third-party mini apps Terms of Service for this bot, when showing the mini app installation prompt, an additional mandatory checkbox to accept the mini apps TOS and a disclaimer indicating that this Mini App is not affiliated to Telegram should be shown |
| `bot_id` | `long` | Required | Bot ID |
| `short_name` | `string` | Required | Attachment menu item name |
| `peer_types` | `Vector<`[`AttachMenuPeerType`](../../type/AttachMenuPeerType/README.md)`>` | Optional `flags.3` | List of dialog types where this attachment menu entry should be shown |
| `icons` | `Vector<`[`AttachMenuBotIcon`](../../type/AttachMenuBotIcon/README.md)`>` | Required | List of platform-specific static icons and animations to use for the attachment menu button |

## Type

[`AttachMenuBot`](../../type/AttachMenuBot/README.md)

## Related

[`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`attachMenuBotIcon`](../../constructor/attachMenuBotIcon/README.md) , [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md) , [`updateAttachMenuBots`](../../constructor/updateAttachMenuBots/README.md) , [`attachMenuBotIconColor`](../../constructor/attachMenuBotIconColor/README.md) , [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) , [`attachMenuPeerTypeBotPM`](../../constructor/attachMenuPeerTypeBotPM/README.md) , [`attachMenuPeerTypeSameBotPM`](../../constructor/attachMenuPeerTypeSameBotPM/README.md)

## Layer history

* [Layer 163](../../layer/163/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Added
