[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getRecentStickers

# messages.getRecentStickers

Get recent stickers

```tl
messages.getRecentStickers#9da9403b flags:# attached:flags.0?true hash:long = messages.RecentStickers;
```

* ID : `#9da9403b`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getRecentStickers/](https://tl.liveproto.dev/method/messages.getRecentStickers/)
* Telegram docs : [core.telegram.org/method/messages.getRecentStickers](https://core.telegram.org/method/messages.getRecentStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `attached` | `true` | Flag `flags.0` | Get stickers recently attached to photo or video files |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.RecentStickers`](../../type/messages.RecentStickers/README.md)

Constructors that can be returned : [`messages.recentStickersNotModified`](../../constructor/messages.recentStickersNotModified/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md)

## Related

[`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.saveRecentSticker`](../../method/messages.saveRecentSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
