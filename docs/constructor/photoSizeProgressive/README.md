[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / photoSizeProgressive

# photoSizeProgressive

Progressively encoded photosize

```tl
photoSizeProgressive#fa3efb95 type:string w:int h:int sizes:Vector<int> = PhotoSize;
```

* ID : `#fa3efb95`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/photoSizeProgressive/](https://tl.liveproto.dev/constructor/photoSizeProgressive/)
* Telegram docs : [core.telegram.org/constructor/photoSizeProgressive](https://core.telegram.org/constructor/photoSizeProgressive)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | `string` | Required | [PhotoSize](../../type/PhotoSize/README.md).type value |
| `w` | `int` | Required | Photo width |
| `h` | `int` | Required | Photo height |
| `sizes` | `Vector<int>` | Required | Sizes of progressive JPEG file prefixes, which can be used to preliminarily show the image |

## Type

[`PhotoSize`](../../type/PhotoSize/README.md)

Other constructors of this type : [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md)

## Related

[`photoSize`](../../constructor/photoSize/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md) , [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) , [`photo`](../../constructor/photo/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md)

## Layer history

* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
