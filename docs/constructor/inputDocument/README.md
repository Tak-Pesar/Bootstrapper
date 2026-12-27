[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputDocument

# inputDocument

Defines a document for subsequent interaction

```tl
inputDocument#1abfb575 id:long access_hash:long file_reference:bytes = InputDocument;
```

* ID : `#1abfb575`
* Schema : API , Layer 233
* Added : [Layer 10](../../layer/10/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputDocument/](https://tl.liveproto.dev/constructor/inputDocument/)
* Telegram docs : [core.telegram.org/constructor/inputDocument](https://core.telegram.org/constructor/inputDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Document ID |
| `access_hash` | `long` | Required | access\_hash parameter from the document constructor |
| `file_reference` | `bytes` | Required | File reference |

## Type

[`InputDocument`](../../type/InputDocument/README.md)

Other constructors of this type : [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md)

## Related

[`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMessagesFilterDocument`](../../constructor/inputMessagesFilterDocument/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 10](../../layer/10/README.md) : Added
