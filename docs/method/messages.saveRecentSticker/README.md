[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / saveRecentSticker

# messages.saveRecentSticker

Add/remove sticker from recent stickers list

```tl
messages.saveRecentSticker#392718f8 flags:# attached:flags.0?true id:InputDocument unsave:Bool = Bool;
```

* ID : `#392718f8`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.saveRecentSticker/](https://tl.liveproto.dev/method/messages.saveRecentSticker/)
* Telegram docs : [core.telegram.org/method/messages.saveRecentSticker](https://core.telegram.org/method/messages.saveRecentSticker)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `attached` | `true` | Flag `flags.0` | Whether to add/remove stickers recently attached to photo or video files |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | Sticker |
| `unsave` | [`Bool`](../../type/Bool/README.md) | Required | Whether to save or unsave the sticker |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKER_ID_INVALID` | The provided sticker ID is invalid |

## Related

[`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
