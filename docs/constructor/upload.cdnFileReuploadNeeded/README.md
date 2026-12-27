[Overview](../../README.md) / [Constructors](../../constructors.md) / [upload](../../constructors.md#upload) / cdnFileReuploadNeeded

# upload.cdnFileReuploadNeeded

The file was cleared from the temporary RAM cache of the CDN and has to be re-uploaded

```tl
upload.cdnFileReuploadNeeded#eea8e46e request_token:bytes = upload.CdnFile;
```

* ID : `#eea8e46e`
* Schema : API , Layer 233
* Added : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/upload.cdnFileReuploadNeeded/](https://tl.liveproto.dev/constructor/upload.cdnFileReuploadNeeded/)
* Telegram docs : [core.telegram.org/constructor/upload.cdnFileReuploadNeeded](https://core.telegram.org/constructor/upload.cdnFileReuploadNeeded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `request_token` | `bytes` | Required | Request token (see CDN) |

## Type

[`upload.CdnFile`](../../type/upload.CdnFile/README.md)

Other constructors of this type : [`upload.cdnFile`](../../constructor/upload.cdnFile/README.md)

## Related

[`upload.cdnFile`](../../constructor/upload.cdnFile/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md) , [`upload.file`](../../constructor/upload.file/README.md) , [`upload.webFile`](../../constructor/upload.webFile/README.md)

## Layer history

* [Layer 66](../../layer/66/README.md) : Added
