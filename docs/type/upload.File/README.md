[Overview](../../README.md) / [Types](../../types.md) / [upload](../../types.md#upload) / File

# upload.File

Contains info on file

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/upload.File/](https://tl.liveproto.dev/type/upload.File/)
* Telegram docs : [core.telegram.org/type/upload.File](https://core.telegram.org/type/upload.File)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`upload.file`](../../constructor/upload.file/README.md) | `#096a18d5` | File content |
| [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md) | `#f18cda44` | The file must be downloaded from a CDN DC |

## Signature

```tl
upload.file#96a18d5 type:storage.FileType mtime:int bytes:bytes = upload.File;
upload.fileCdnRedirect#f18cda44 dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes file_hashes:Vector<FileHash> = upload.File;
```

## Used by

### Returned by 1

[`upload.getFile`](../../method/upload.getFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
