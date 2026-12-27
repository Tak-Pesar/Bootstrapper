[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / clearRecentStickers

# messages.clearRecentStickers

Clear recent stickers

```tl
messages.clearRecentStickers#8999602d flags:# attached:flags.0?true = Bool;
```

* ID : `#8999602d`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.clearRecentStickers/](https://tl.liveproto.dev/method/messages.clearRecentStickers/)
* Telegram docs : [core.telegram.org/method/messages.clearRecentStickers](https://core.telegram.org/method/messages.clearRecentStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `attached` | `true` | Flag `flags.0` | Set this flag to clear the list of stickers recently attached to photo or video files |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md) , [`messages.saveRecentSticker`](../../method/messages.saveRecentSticker/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
