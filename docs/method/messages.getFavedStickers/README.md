[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getFavedStickers

# messages.getFavedStickers

Get faved stickers

```tl
messages.getFavedStickers#4f1aaa9 hash:long = messages.FavedStickers;
```

* ID : `#04f1aaa9`
* Schema : API , Layer 233
* Added : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getFavedStickers/](https://tl.liveproto.dev/method/messages.getFavedStickers/)
* Telegram docs : [core.telegram.org/method/messages.getFavedStickers](https://core.telegram.org/method/messages.getFavedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.FavedStickers`](../../type/messages.FavedStickers/README.md)

Constructors that can be returned : [`messages.favedStickersNotModified`](../../constructor/messages.favedStickersNotModified/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md)

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md) , [`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Added
