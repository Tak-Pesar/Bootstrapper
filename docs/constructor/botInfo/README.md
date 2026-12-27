[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInfo

# botInfo

Info about bots (available bot commands, etc)

```tl
botInfo#4d8a0299 flags:# has_preview_medias:flags.6?true user_id:flags.0?long description:flags.1?string description_photo:flags.4?Photo description_document:flags.5?Document commands:flags.2?Vector<BotCommand> menu_button:flags.3?BotMenuButton privacy_policy_url:flags.7?string app_settings:flags.8?BotAppSettings verifier_settings:flags.9?BotVerifierSettings = BotInfo;
```

* ID : `#4d8a0299`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInfo/](https://tl.liveproto.dev/constructor/botInfo/)
* Telegram docs : [core.telegram.org/constructor/botInfo](https://core.telegram.org/constructor/botInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_preview_medias` | `true` | Flag `flags.6` | If set, the bot has some preview medias for the configured Main Mini App, see here for more info on Main Mini App preview medias |
| `user_id` | `long` | Optional `flags.0` | ID of the bot |
| `description` | `string` | Optional `flags.1` | Description of the bot |
| `description_photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.4` | Description photo |
| `description_document` | [`Document`](../../type/Document/README.md) | Optional `flags.5` | Description animation in MPEG4 format |
| `commands` | `Vector<`[`BotCommand`](../../type/BotCommand/README.md)`>` | Optional `flags.2` | Bot commands that can be used in the chat |
| `menu_button` | [`BotMenuButton`](../../type/BotMenuButton/README.md) | Optional `flags.3` | Indicates the action to execute when pressing the in-UI menu button for bots |
| `privacy_policy_url` | `string` | Optional `flags.7` | The HTTP link to the privacy policy of the bot. If not set, then the /privacy command must be used, if supported by the bot (i.e. if it's present in the commands vector). If it isn't supported, then https://telegram.org/privacy-tpa must be opened, instead |
| `app_settings` | [`BotAppSettings`](../../type/BotAppSettings/README.md) | Optional `flags.8` | Mini app settings |
| `verifier_settings` | [`BotVerifierSettings`](../../type/BotVerifierSettings/README.md) | Optional `flags.9` | This bot can verify peers: this field contains more info about the verification the bot can assign to peers |

## Type

[`BotInfo`](../../type/BotInfo/README.md)

## Related

[`botApp`](../../constructor/botApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botVerification`](../../constructor/botVerification/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md) , [`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 185](../../layer/185/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
