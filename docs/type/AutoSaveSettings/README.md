[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AutoSaveSettings

# AutoSaveSettings

Media autosave settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AutoSaveSettings/](https://tl.liveproto.dev/type/AutoSaveSettings/)
* Telegram docs : [core.telegram.org/type/AutoSaveSettings](https://core.telegram.org/type/AutoSaveSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`autoSaveSettings`](../../constructor/autoSaveSettings/README.md) | `#c84834ce` | Media autosave settings |

## Signature

```tl
autoSaveSettings#c84834ce flags:# photos:flags.0?true videos:flags.1?true video_max_size:flags.2?long = AutoSaveSettings;
```

## Used by

### Accepted by 1

[`account.saveAutoSaveSettings`](../../method/account.saveAutoSaveSettings/README.md)

### Contained in 2

[`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) , [`autoSaveException`](../../constructor/autoSaveException/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
