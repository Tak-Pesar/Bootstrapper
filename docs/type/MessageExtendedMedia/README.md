[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageExtendedMedia

# MessageExtendedMedia

Paid media, see here for more info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageExtendedMedia/](https://tl.liveproto.dev/type/MessageExtendedMedia/)
* Telegram docs : [core.telegram.org/type/MessageExtendedMedia](https://core.telegram.org/type/MessageExtendedMedia)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageExtendedMediaPreview`](../../constructor/messageExtendedMediaPreview/README.md) | `#ad628cc8` | Paid media preview for not yet purchased paid media, see here for more info |
| [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) | `#ee479c64` | Already purchased paid media, see here for more info |

## Signature

```tl
messageExtendedMediaPreview#ad628cc8 flags:# w:flags.0?int h:flags.0?int thumb:flags.1?PhotoSize video_duration:flags.2?int = MessageExtendedMedia;
messageExtendedMedia#ee479c64 media:MessageMedia = MessageExtendedMedia;
```

## Used by

### Contained in 3

[`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`updateMessageExtendedMedia`](../../constructor/updateMessageExtendedMedia/README.md)

## Layer history

* [Layer 146](../../layer/146/README.md) : Added
