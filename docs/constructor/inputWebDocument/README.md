[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputWebDocument

# inputWebDocument

The document

```tl
inputWebDocument#9bed434d url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = InputWebDocument;
```

* ID : `#9bed434d`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputWebDocument/](https://tl.liveproto.dev/constructor/inputWebDocument/)
* Telegram docs : [core.telegram.org/constructor/inputWebDocument](https://core.telegram.org/constructor/inputWebDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | Remote document URL to be downloaded using the appropriate method |
| `size` | `int` | Required | Remote file size |
| `mime_type` | `string` | Required | Mime type |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/DocumentAttribute/README.md)`>` | Required | Attributes for media types |

## Type

[`InputWebDocument`](../../type/InputWebDocument/README.md)

## Related

[`inputDocument`](../../constructor/inputDocument/README.md) , [`webDocument`](../../constructor/webDocument/README.md) , [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
