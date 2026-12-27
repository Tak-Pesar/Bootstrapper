[Overview](../../README.md) / [Types](../../types.md) / [upload](../../types.md#upload) / WebFile

# upload.WebFile

Remote file

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/upload.WebFile/](https://tl.liveproto.dev/type/upload.WebFile/)
* Telegram docs : [core.telegram.org/type/upload.WebFile](https://core.telegram.org/type/upload.WebFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`upload.webFile`](../../constructor/upload.webFile/README.md) | `#21e753bc` | Represents a chunk of an HTTP webfile downloaded through telegram's secure MTProto servers |

## Signature

```tl
upload.webFile#21e753bc size:int mime_type:string file_type:storage.FileType mtime:int bytes:bytes = upload.WebFile;
```

## Used by

### Returned by 1

[`upload.getWebFile`](../../method/upload.getWebFile/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
