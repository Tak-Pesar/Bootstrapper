[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getArchivedStickers

# messages.getArchivedStickers

Get all archived stickers

```tl
messages.getArchivedStickers#57f17692 flags:# masks:flags.0?true emojis:flags.1?true offset_id:long limit:int = messages.ArchivedStickers;
```

* ID : `#57f17692`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getArchivedStickers/](https://tl.liveproto.dev/method/messages.getArchivedStickers/)
* Telegram docs : [core.telegram.org/method/messages.getArchivedStickers](https://core.telegram.org/method/messages.getArchivedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `masks` | `true` | Flag `flags.0` | Get mask stickers |
| `emojis` | `true` | Flag `flags.1` | Get custom emoji stickers |
| `offset_id` | `long` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.ArchivedStickers`](../../type/messages.ArchivedStickers/README.md)

Constructors that can be returned : [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md)

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md) , [`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
