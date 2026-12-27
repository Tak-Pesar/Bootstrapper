[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / setEmojiStickers

# channels.setEmojiStickers

Set a custom emoji stickerset for supergroups. Only usable after reaching at least the boost level specified in the group\_emoji\_stickers\_level\_min config parameter

```tl
channels.setEmojiStickers#3cd930b7 channel:InputChannel stickerset:InputStickerSet = Bool;
```

* ID : `#3cd930b7`
* Schema : API , Layer 233
* Added : [Layer 174](../../layer/174/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.setEmojiStickers/](https://tl.liveproto.dev/method/channels.setEmojiStickers/)
* Telegram docs : [core.telegram.org/method/channels.setEmojiStickers](https://core.telegram.org/method/channels.setEmojiStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | The custom emoji stickerset to associate to the supergroup |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.setStickers`](../../method/channels.setStickers/README.md) , [`channels.updateEmojiStatus`](../../method/channels.updateEmojiStatus/README.md)

## Layer history

* [Layer 174](../../layer/174/README.md) : Added
