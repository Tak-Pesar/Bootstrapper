[Overview](../../README.md) / [Types](../../types.md) / [upload](../../types.md#upload) / CdnFile

# upload.CdnFile

Represents the download status of a CDN file

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/upload.CdnFile/](https://tl.liveproto.dev/type/upload.CdnFile/)
* Telegram docs : [core.telegram.org/type/upload.CdnFile](https://core.telegram.org/type/upload.CdnFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`upload.cdnFileReuploadNeeded`](../../constructor/upload.cdnFileReuploadNeeded/README.md) | `#eea8e46e` | The file was cleared from the temporary RAM cache of the CDN and has to be re-uploaded |
| [`upload.cdnFile`](../../constructor/upload.cdnFile/README.md) | `#a99fca4f` | Represent a chunk of a CDN file |

## Signature

```tl
upload.cdnFileReuploadNeeded#eea8e46e request_token:bytes = upload.CdnFile;
upload.cdnFile#a99fca4f bytes:bytes = upload.CdnFile;
```

## Used by

### Returned by 1

[`upload.getCdnFile`](../../method/upload.getCdnFile/README.md)

## Layer history

* [Layer 66](../../layer/66/README.md) : Added
