[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getFeaturedEmojiStickers

# messages.getFeaturedEmojiStickers

Gets featured custom emoji stickersets

```tl
messages.getFeaturedEmojiStickers#ecf6736 hash:long = messages.FeaturedStickers;
```

* ID : `#0ecf6736`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getFeaturedEmojiStickers/](https://tl.liveproto.dev/method/messages.getFeaturedEmojiStickers/)
* Telegram docs : [core.telegram.org/method/messages.getFeaturedEmojiStickers](https://core.telegram.org/method/messages.getFeaturedEmojiStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.FeaturedStickers`](../../type/messages.FeaturedStickers/README.md)

Constructors that can be returned : [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md)

## Related

[`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getEmojiStickerGroups`](../../method/messages.getEmojiStickerGroups/README.md) , [`messages.getOldFeaturedStickers`](../../method/messages.getOldFeaturedStickers/README.md) , [`messages.readFeaturedStickers`](../../method/messages.readFeaturedStickers/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
