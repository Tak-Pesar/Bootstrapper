[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getStickers

# messages.getStickers

Get stickers by emoji

```tl
messages.getStickers#d5a5d3a1 emoticon:string hash:long = messages.Stickers;
```

* ID : `#d5a5d3a1`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getStickers/](https://tl.liveproto.dev/method/messages.getStickers/)
* Telegram docs : [core.telegram.org/method/messages.getStickers](https://core.telegram.org/method/messages.getStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `emoticon` | `string` | Required | The emoji |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.Stickers`](../../type/messages.Stickers/README.md)

Constructors that can be returned : [`messages.stickersNotModified`](../../constructor/messages.stickersNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMOTICON_EMPTY` | The emoji is empty |

## Related

[`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md) , [`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 79](../../layer/79/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
* [Layer 56](../../layer/56/README.md) : Removed
* [Layer 22](../../layer/22/README.md) : Added
