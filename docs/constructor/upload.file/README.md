[Overview](../../README.md) / [Constructors](../../constructors.md) / [upload](../../constructors.md#upload) / file

# upload.file

File content

```tl
upload.file#96a18d5 type:storage.FileType mtime:int bytes:bytes = upload.File;
```

* ID : `#096a18d5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/upload.file/](https://tl.liveproto.dev/constructor/upload.file/)
* Telegram docs : [core.telegram.org/constructor/upload.file](https://core.telegram.org/constructor/upload.file)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`storage.FileType`](../../type/storage.FileType/README.md) | Required | File type |
| `mtime` | `int` | Required | Modification time |
| `bytes` | `bytes` | Required | Binary data, file content |

## Type

[`upload.File`](../../type/upload.File/README.md)

Other constructors of this type : [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md)

## Related

[`upload.cdnFile`](../../constructor/upload.cdnFile/README.md) , [`upload.webFile`](../../constructor/upload.webFile/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md) , [`upload.cdnFileReuploadNeeded`](../../constructor/upload.cdnFileReuploadNeeded/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
