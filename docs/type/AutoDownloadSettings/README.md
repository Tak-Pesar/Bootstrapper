[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AutoDownloadSettings

# AutoDownloadSettings

Media autodownload settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AutoDownloadSettings/](https://tl.liveproto.dev/type/AutoDownloadSettings/)
* Telegram docs : [core.telegram.org/type/AutoDownloadSettings](https://core.telegram.org/type/AutoDownloadSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) | `#baa57628` | Autodownload settings |

## Signature

```tl
autoDownloadSettings#baa57628 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true stories_preload:flags.4?true photo_size_max:int video_size_max:long file_size_max:long video_upload_maxbitrate:int small_queue_active_operations_max:int large_queue_active_operations_max:int = AutoDownloadSettings;
```

## Used by

### Accepted by 1

[`account.saveAutoDownloadSettings`](../../method/account.saveAutoDownloadSettings/README.md)

### Contained in 1

[`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md)

## Layer history

* [Layer 96](../../layer/96/README.md) : Added
