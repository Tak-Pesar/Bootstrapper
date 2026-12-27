[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPhoto

# InputPhoto

Defines a photo for further interaction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPhoto/](https://tl.liveproto.dev/type/InputPhoto/)
* Telegram docs : [core.telegram.org/type/InputPhoto](https://core.telegram.org/type/InputPhoto)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPhotoEmpty`](../../constructor/inputPhotoEmpty/README.md) | `#1cd7bf0d` | Empty constructor |
| [`inputPhoto`](../../constructor/inputPhoto/README.md) | `#3bb3b94a` | Defines a photo for further interaction |

## Signature

```tl
inputPhotoEmpty#1cd7bf0d = InputPhoto;
inputPhoto#3bb3b94a id:long access_hash:long file_reference:bytes = InputPhoto;
```

## Used by

### Accepted by 3

[`account.reportProfilePhoto`](../../method/account.reportProfilePhoto/README.md) , [`photos.deletePhotos`](../../method/photos.deletePhotos/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md)

### Contained in 9

[`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputRichFilePhoto`](../../constructor/inputRichFilePhoto/README.md) , [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputStickeredMediaPhoto`](../../constructor/inputStickeredMediaPhoto/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
