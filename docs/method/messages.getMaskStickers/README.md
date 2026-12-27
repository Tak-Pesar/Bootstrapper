[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMaskStickers

# messages.getMaskStickers

Get installed mask stickers

```tl
messages.getMaskStickers#640f82b8 hash:long = messages.AllStickers;
```

* ID : `#640f82b8`
* Schema : API , Layer 233
* Added : [Layer 56](../../layer/56/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMaskStickers/](https://tl.liveproto.dev/method/messages.getMaskStickers/)
* Telegram docs : [core.telegram.org/method/messages.getMaskStickers](https://core.telegram.org/method/messages.getMaskStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.AllStickers`](../../type/messages.AllStickers/README.md)

Constructors that can be returned : [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md)

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Added
