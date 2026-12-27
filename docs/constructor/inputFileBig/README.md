[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputFileBig

# inputFileBig

Assigns a big file (over 10 MB in size), saved in part using the method [upload.saveBigFilePart](../../method/upload.saveBigFilePart/README.md)

```tl
inputFileBig#fa4f0bb5 id:long parts:int name:string = InputFile;
```

* ID : `#fa4f0bb5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputFileBig/](https://tl.liveproto.dev/constructor/inputFileBig/)
* Telegram docs : [core.telegram.org/constructor/inputFileBig](https://core.telegram.org/constructor/inputFileBig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Random file id, created by the client |
| `parts` | `int` | Required | Number of parts saved |
| `name` | `string` | Required | Full file name |

## Type

[`InputFile`](../../type/InputFile/README.md)

Other constructors of this type : [`inputFile`](../../constructor/inputFile/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md)

## Related

[`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
