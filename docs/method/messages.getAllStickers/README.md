[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getAllStickers

# messages.getAllStickers

Get all installed stickers

```tl
messages.getAllStickers#b8a0a1a8 hash:long = messages.AllStickers;
```

* ID : `#b8a0a1a8`
* Schema : API , Layer 233
* Added : [Layer 22](../../layer/22/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getAllStickers/](https://tl.liveproto.dev/method/messages.getAllStickers/)
* Telegram docs : [core.telegram.org/method/messages.getAllStickers](https://core.telegram.org/method/messages.getAllStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.AllStickers`](../../type/messages.AllStickers/README.md)

Constructors that can be returned : [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md)

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md) , [`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 43](../../layer/43/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Added
