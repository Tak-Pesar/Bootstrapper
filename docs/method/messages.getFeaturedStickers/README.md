[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getFeaturedStickers

# messages.getFeaturedStickers

Get featured stickers

```tl
messages.getFeaturedStickers#64780b14 hash:long = messages.FeaturedStickers;
```

* ID : `#64780b14`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getFeaturedStickers/](https://tl.liveproto.dev/method/messages.getFeaturedStickers/)
* Telegram docs : [core.telegram.org/method/messages.getFeaturedStickers](https://core.telegram.org/method/messages.getFeaturedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.FeaturedStickers`](../../type/messages.FeaturedStickers/README.md)

Constructors that can be returned : [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md)

## Related

[`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.getOldFeaturedStickers`](../../method/messages.getOldFeaturedStickers/README.md) , [`messages.readFeaturedStickers`](../../method/messages.readFeaturedStickers/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
