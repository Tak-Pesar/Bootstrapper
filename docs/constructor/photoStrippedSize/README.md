[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / photoStrippedSize

# photoStrippedSize

A low-resolution compressed JPG payload

```tl
photoStrippedSize#e0b0bc2e type:string bytes:bytes = PhotoSize;
```

* ID : `#e0b0bc2e`
* Schema : API , Layer 233
* Added : [Layer 92](../../layer/92/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/photoStrippedSize/](https://tl.liveproto.dev/constructor/photoStrippedSize/)
* Telegram docs : [core.telegram.org/constructor/photoStrippedSize](https://core.telegram.org/constructor/photoStrippedSize)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | `string` | Required | [PhotoSize](../../type/PhotoSize/README.md).type value |
| `bytes` | `bytes` | Required | Thumbnail data, see stripped thumbnails |

## Type

[`PhotoSize`](../../type/PhotoSize/README.md)

Other constructors of this type : [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md)

## Related

[`photoSize`](../../constructor/photoSize/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md) , [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) , [`photo`](../../constructor/photo/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md)

## Layer history

* [Layer 92](../../layer/92/README.md) : Added
