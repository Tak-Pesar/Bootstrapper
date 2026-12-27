[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMyStickers

# messages.getMyStickers

Fetch all stickersets owned by the current user

```tl
messages.getMyStickers#d0b5e1fc offset_id:long limit:int = messages.MyStickers;
```

* ID : `#d0b5e1fc`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMyStickers/](https://tl.liveproto.dev/method/messages.getMyStickers/)
* Telegram docs : [core.telegram.org/method/messages.getMyStickers](https://core.telegram.org/method/messages.getMyStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset_id` | `long` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.MyStickers`](../../type/messages.MyStickers/README.md)

Constructors that can be returned : [`messages.myStickers`](../../constructor/messages.myStickers/README.md)

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
