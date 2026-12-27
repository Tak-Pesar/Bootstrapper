[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputFile

# inputFile

Defines a file saved in parts using the method [upload.saveFilePart](../../method/upload.saveFilePart/README.md)

```tl
inputFile#f52ff27f id:long parts:int name:string md5_checksum:string = InputFile;
```

* ID : `#f52ff27f`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputFile/](https://tl.liveproto.dev/constructor/inputFile/)
* Telegram docs : [core.telegram.org/constructor/inputFile](https://core.telegram.org/constructor/inputFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Random file identifier created by the client |
| `parts` | `int` | Required | Number of parts saved |
| `name` | `string` | Required | Full name of the file |
| `md5_checksum` | `string` | Required | In case the file's md5-hash was passed, contents of the file will be checked prior to use |

## Type

[`InputFile`](../../type/InputFile/README.md)

Other constructors of this type : [`inputFileBig`](../../constructor/inputFileBig/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md)

## Related

[`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputFileBig`](../../constructor/inputFileBig/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
