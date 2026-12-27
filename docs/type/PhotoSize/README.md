[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PhotoSize

# PhotoSize

Location of a certain size of a picture

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PhotoSize/](https://tl.liveproto.dev/type/PhotoSize/)
* Telegram docs : [core.telegram.org/type/PhotoSize](https://core.telegram.org/type/PhotoSize)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) | `#0e17e23c` | Empty constructor. Image with this thumbnail is unavailable |
| [`photoSize`](../../constructor/photoSize/README.md) | `#75c78e60` | Image description |
| [`photoCachedSize`](../../constructor/photoCachedSize/README.md) | `#021e1ad6` | Description of an image and its content |
| [`photoStrippedSize`](../../constructor/photoStrippedSize/README.md) | `#e0b0bc2e` | A low-resolution compressed JPG payload |
| [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) | `#fa3efb95` | Progressively encoded photosize |
| [`photoPathSize`](../../constructor/photoPathSize/README.md) | `#d8214d41` | Messages with animated stickers can have a compressed svg (\< 300 bytes) to show the outline of the sticker before fetching the actual lottie animation |

## Signature

```tl
photoSizeEmpty#e17e23c type:string = PhotoSize;
photoSize#75c78e60 type:string w:int h:int size:int = PhotoSize;
photoCachedSize#21e1ad6 type:string w:int h:int bytes:bytes = PhotoSize;
photoStrippedSize#e0b0bc2e type:string bytes:bytes = PhotoSize;
photoSizeProgressive#fa3efb95 type:string w:int h:int sizes:Vector<int> = PhotoSize;
photoPathSize#d8214d41 type:string bytes:bytes = PhotoSize;
```

## Used by

### Contained in 4

[`document`](../../constructor/document/README.md) , [`messageExtendedMediaPreview`](../../constructor/messageExtendedMediaPreview/README.md) , [`photo`](../../constructor/photo/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
