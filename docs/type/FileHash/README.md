[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / FileHash

# FileHash

Hash of an uploaded file, to be checked for validity after download

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/FileHash/](https://tl.liveproto.dev/type/FileHash/)
* Telegram docs : [core.telegram.org/type/FileHash](https://core.telegram.org/type/FileHash)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`fileHash`](../../constructor/fileHash/README.md) | `#f39b035c` | SHA256 Hash of an uploaded file, to be checked for validity after download |

## Signature

```tl
fileHash#f39b035c offset:long limit:int hash:bytes = FileHash;
```

## Used by

### Returned by 3

[`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md)

### Contained in 1

[`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Added
