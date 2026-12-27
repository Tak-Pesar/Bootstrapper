[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / photoPathSize

# photoPathSize

Messages with animated stickers can have a compressed svg (\< 300 bytes) to show the outline of the sticker before fetching the actual lottie animation

```tl
photoPathSize#d8214d41 type:string bytes:bytes = PhotoSize;
```

* ID : `#d8214d41`
* Schema : API , Layer 233
* Added : [Layer 121](../../layer/121/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/photoPathSize/](https://tl.liveproto.dev/constructor/photoPathSize/)
* Telegram docs : [core.telegram.org/constructor/photoPathSize](https://core.telegram.org/constructor/photoPathSize)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | `string` | Required | Always j |
| `bytes` | `bytes` | Required | Compressed SVG path payload, see vector thumbnails |

## Type

[`PhotoSize`](../../type/PhotoSize/README.md)

Other constructors of this type : [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md)

## Related

[`photoSize`](../../constructor/photoSize/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) , [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) , [`photo`](../../constructor/photo/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md)

## Layer history

* [Layer 121](../../layer/121/README.md) : Added
