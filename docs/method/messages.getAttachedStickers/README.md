[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getAttachedStickers

# messages.getAttachedStickers

Get stickers attached to a photo or video

```tl
messages.getAttachedStickers#cc5b67cc media:InputStickeredMedia = Vector<StickerSetCovered>;
```

* ID : `#cc5b67cc`
* Schema : API , Layer 233
* Added : [Layer 56](../../layer/56/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getAttachedStickers/](https://tl.liveproto.dev/method/messages.getAttachedStickers/)
* Telegram docs : [core.telegram.org/method/messages.getAttachedStickers](https://core.telegram.org/method/messages.getAttachedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `media` | [`InputStickeredMedia`](../../type/InputStickeredMedia/README.md) | Required | Stickered media |

## Result

`Vector<`[`StickerSetCovered`](../../type/StickerSetCovered/README.md)`>`

Constructors that can be returned : [`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`stickerSetMultiCovered`](../../constructor/stickerSetMultiCovered/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md) , [`stickerSetNoCovered`](../../constructor/stickerSetNoCovered/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MEDIA_EMPTY` | The provided media object is invalid |

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md) , [`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Added
