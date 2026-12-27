[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / photoCachedSize

# photoCachedSize

Description of an image and its content

```tl
photoCachedSize#21e1ad6 type:string w:int h:int bytes:bytes = PhotoSize;
```

* ID : `#021e1ad6`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/photoCachedSize/](https://tl.liveproto.dev/constructor/photoCachedSize/)
* Telegram docs : [core.telegram.org/constructor/photoCachedSize](https://core.telegram.org/constructor/photoCachedSize)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | `string` | Required | [PhotoSize](../../type/PhotoSize/README.md).type value |
| `w` | `int` | Required | Image width |
| `h` | `int` | Required | Image height |
| `bytes` | `bytes` | Required | Binary data, file content |

## Type

[`PhotoSize`](../../type/PhotoSize/README.md)

Other constructors of this type : [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md)

## Related

[`photoSize`](../../constructor/photoSize/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md) , [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) , [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) , [`photo`](../../constructor/photo/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md)

## Layer history

* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
