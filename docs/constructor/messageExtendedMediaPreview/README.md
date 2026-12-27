[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageExtendedMediaPreview

# messageExtendedMediaPreview

Paid media preview for not yet purchased paid media, see here for more info

```tl
messageExtendedMediaPreview#ad628cc8 flags:# w:flags.0?int h:flags.0?int thumb:flags.1?PhotoSize video_duration:flags.2?int = MessageExtendedMedia;
```

* ID : `#ad628cc8`
* Schema : API , Layer 233
* Added : [Layer 146](../../layer/146/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageExtendedMediaPreview/](https://tl.liveproto.dev/constructor/messageExtendedMediaPreview/)
* Telegram docs : [core.telegram.org/constructor/messageExtendedMediaPreview](https://core.telegram.org/constructor/messageExtendedMediaPreview)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `w` | `int` | Optional `flags.0` | Width |
| `h` | `int` | Optional `flags.0` | Height |
| `thumb` | [`PhotoSize`](../../type/PhotoSize/README.md) | Optional `flags.1` | Extremely low resolution thumbnail |
| `video_duration` | `int` | Optional `flags.2` | Video duration for videos |

## Type

[`MessageExtendedMedia`](../../type/MessageExtendedMedia/README.md)

Other constructors of this type : [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md)

## Related

[`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`updateMessageExtendedMedia`](../../constructor/updateMessageExtendedMedia/README.md) , [`botPreviewMedia`](../../constructor/botPreviewMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md)

## Layer history

* [Layer 146](../../layer/146/README.md) : Added
