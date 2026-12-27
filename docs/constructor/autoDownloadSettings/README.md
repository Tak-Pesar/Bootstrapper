[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / autoDownloadSettings

# autoDownloadSettings

Autodownload settings

```tl
autoDownloadSettings#baa57628 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true stories_preload:flags.4?true photo_size_max:int video_size_max:long file_size_max:long video_upload_maxbitrate:int small_queue_active_operations_max:int large_queue_active_operations_max:int = AutoDownloadSettings;
```

* ID : `#baa57628`
* Schema : API , Layer 233
* Added : [Layer 96](../../layer/96/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/autoDownloadSettings/](https://tl.liveproto.dev/constructor/autoDownloadSettings/)
* Telegram docs : [core.telegram.org/constructor/autoDownloadSettings](https://core.telegram.org/constructor/autoDownloadSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `disabled` | `true` | Flag `flags.0` | Disable automatic media downloads? |
| `video_preload_large` | `true` | Flag `flags.1` | Whether to preload the first seconds of videos larger than the specified limit |
| `audio_preload_next` | `true` | Flag `flags.2` | Whether to preload the next audio track when you're listening to music |
| `phonecalls_less_data` | `true` | Flag `flags.3` | Whether to enable data saving mode in phone calls |
| `stories_preload` | `true` | Flag `flags.4` | Whether to preload stories; in particular, the first [documentAttributeVideo](../../constructor/documentAttributeVideo/README.md).preload\_prefix\_size bytes of story videos should be preloaded |
| `photo_size_max` | `int` | Required | Maximum size of photos to preload |
| `video_size_max` | `long` | Required | Maximum size of videos to preload |
| `file_size_max` | `long` | Required | Maximum size of other files to preload |
| `video_upload_maxbitrate` | `int` | Required | Maximum suggested bitrate for uploading videos |
| `small_queue_active_operations_max` | `int` | Required | A limit, specifying the maximum number of files that should be downloaded in parallel from the same DC, for files smaller than 20MB |
| `large_queue_active_operations_max` | `int` | Required | A limit, specifying the maximum number of files that should be downloaded in parallel from the same DC, for files bigger than 20MB |

## Type

[`AutoDownloadSettings`](../../type/AutoDownloadSettings/README.md)

## Related

[`autoSaveSettings`](../../constructor/autoSaveSettings/README.md) , [`updateAutoSaveSettings`](../../constructor/updateAutoSaveSettings/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`autoSaveException`](../../constructor/autoSaveException/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 159](../../layer/159/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Changed
* [Layer 96](../../layer/96/README.md) : Added
