[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / setStickers

# channels.setStickers

Associate a stickerset to the supergroup

```tl
channels.setStickers#ea8ca4f9 channel:InputChannel stickerset:InputStickerSet = Bool;
```

* ID : `#ea8ca4f9`
* Schema : API , Layer 233
* Added : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.setStickers/](https://tl.liveproto.dev/method/channels.setStickers/)
* Telegram docs : [core.telegram.org/method/channels.setStickers](https://core.telegram.org/method/channels.setStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | The stickerset to associate |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PARTICIPANTS_TOO_FEW` | Not enough participants |
| 406 | `STICKERSET_OWNER_ANONYMOUS` | Provided stickerset can't be installed as group stickerset to prevent admin deanonymization |

## Related

[`channels.setEmojiStickers`](../../method/channels.setEmojiStickers/README.md)

## Layer history

* [Layer 71](../../layer/71/README.md) : Added
