[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botAppSettings

# botAppSettings

Mini app settings

```tl
botAppSettings#c99b1950 flags:# placeholder_path:flags.0?bytes background_color:flags.1?int background_dark_color:flags.2?int header_color:flags.3?int header_dark_color:flags.4?int = BotAppSettings;
```

* ID : `#c99b1950`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botAppSettings/](https://tl.liveproto.dev/constructor/botAppSettings/)
* Telegram docs : [core.telegram.org/constructor/botAppSettings](https://core.telegram.org/constructor/botAppSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `placeholder_path` | `bytes` | Optional `flags.0` | SVG placeholder logo, compressed using the same format used for vector thumbnails |
| `background_color` | `int` | Optional `flags.1` | Default light mode background color |
| `background_dark_color` | `int` | Optional `flags.2` | Default dark mode background color |
| `header_color` | `int` | Optional `flags.3` | Default light mode header color |
| `header_dark_color` | `int` | Optional `flags.4` | Default dark mode header color |

## Type

[`BotAppSettings`](../../type/BotAppSettings/README.md)

## Related

[`botApp`](../../constructor/botApp/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md) , [`botAppNotModified`](../../constructor/botAppNotModified/README.md) , [`inputBotAppID`](../../constructor/inputBotAppID/README.md) , [`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) , [`topPeerCategoryBotsApp`](../../constructor/topPeerCategoryBotsApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
