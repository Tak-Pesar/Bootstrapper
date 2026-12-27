[Overview](../../README.md) / [Constructors](../../constructors.md) / [upload](../../constructors.md#upload) / webFile

# upload.webFile

Represents a chunk of an HTTP webfile downloaded through telegram's secure MTProto servers

```tl
upload.webFile#21e753bc size:int mime_type:string file_type:storage.FileType mtime:int bytes:bytes = upload.WebFile;
```

* ID : `#21e753bc`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/upload.webFile/](https://tl.liveproto.dev/constructor/upload.webFile/)
* Telegram docs : [core.telegram.org/constructor/upload.webFile](https://core.telegram.org/constructor/upload.webFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `size` | `int` | Required | File size |
| `mime_type` | `string` | Required | Mime type |
| `file_type` | [`storage.FileType`](../../type/storage.FileType/README.md) | Required | File type |
| `mtime` | `int` | Required | Modified time |
| `bytes` | `bytes` | Required | Data |

## Type

[`upload.WebFile`](../../type/upload.WebFile/README.md)

## Related

[`upload.file`](../../constructor/upload.file/README.md) , [`upload.cdnFile`](../../constructor/upload.cdnFile/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md) , [`upload.cdnFileReuploadNeeded`](../../constructor/upload.cdnFileReuploadNeeded/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
