[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / autoSaveSettings

# autoSaveSettings

Media autosave settings

```tl
autoSaveSettings#c84834ce flags:# photos:flags.0?true videos:flags.1?true video_max_size:flags.2?long = AutoSaveSettings;
```

* ID : `#c84834ce`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/autoSaveSettings/](https://tl.liveproto.dev/constructor/autoSaveSettings/)
* Telegram docs : [core.telegram.org/constructor/autoSaveSettings](https://core.telegram.org/constructor/autoSaveSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `photos` | `true` | Flag `flags.0` | Whether photos should be autosaved to the gallery |
| `videos` | `true` | Flag `flags.1` | Whether videos should be autosaved to the gallery |
| `video_max_size` | `long` | Optional `flags.2` | If set, specifies a size limit for autosavable videos |

## Type

[`AutoSaveSettings`](../../type/AutoSaveSettings/README.md)

## Related

[`updateAutoSaveSettings`](../../constructor/updateAutoSaveSettings/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`autoSaveException`](../../constructor/autoSaveException/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`privacyKeyStarGiftsAutoSave`](../../constructor/privacyKeyStarGiftsAutoSave/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
