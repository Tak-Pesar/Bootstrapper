[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / faveSticker

# messages.faveSticker

Mark or unmark a sticker as favorite

```tl
messages.faveSticker#b9ffc55b id:InputDocument unfave:Bool = Bool;
```

* ID : `#b9ffc55b`
* Schema : API , Layer 233
* Added : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.faveSticker/](https://tl.liveproto.dev/method/messages.faveSticker/)
* Telegram docs : [core.telegram.org/method/messages.faveSticker](https://core.telegram.org/method/messages.faveSticker)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | Sticker in question |
| `unfave` | [`Bool`](../../type/Bool/README.md) | Required | Whether to add or remove a sticker from favorites |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKER_ID_INVALID` | The provided sticker ID is invalid |

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md)

## Layer history

* [Layer 71](../../layer/71/README.md) : Added
