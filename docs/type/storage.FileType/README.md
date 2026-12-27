[Overview](../../README.md) / [Types](../../types.md) / [storage](../../types.md#storage) / FileType

# storage.FileType

Object describes the file type

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/storage.FileType/](https://tl.liveproto.dev/type/storage.FileType/)
* Telegram docs : [core.telegram.org/type/storage.FileType](https://core.telegram.org/type/storage.FileType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storage.fileUnknown`](../../constructor/storage.fileUnknown/README.md) | `#aa963b05` | Unknown type |
| [`storage.filePartial`](../../constructor/storage.filePartial/README.md) | `#40bc6f52` | Part of a bigger file |
| [`storage.fileJpeg`](../../constructor/storage.fileJpeg/README.md) | `#007efe0e` | JPEG image. MIME type: image/jpeg |
| [`storage.fileGif`](../../constructor/storage.fileGif/README.md) | `#cae1aadf` | GIF image. MIME type: image/gif |
| [`storage.filePng`](../../constructor/storage.filePng/README.md) | `#0a4f63c0` | PNG image. MIME type: image/png |
| [`storage.filePdf`](../../constructor/storage.filePdf/README.md) | `#ae1e508d` | PDF document image. MIME type: application/pdf |
| [`storage.fileMp3`](../../constructor/storage.fileMp3/README.md) | `#528a0677` | Mp3 audio. MIME type: audio/mpeg |
| [`storage.fileMov`](../../constructor/storage.fileMov/README.md) | `#4b09ebbc` | Quicktime video. MIME type: video/quicktime |
| [`storage.fileMp4`](../../constructor/storage.fileMp4/README.md) | `#b3cea0e4` | MPEG-4 video. MIME type: video/mp4 |
| [`storage.fileWebp`](../../constructor/storage.fileWebp/README.md) | `#1081464c` | WEBP image. MIME type: image/webp |

## Signature

```tl
storage.fileUnknown#aa963b05 = storage.FileType;
storage.filePartial#40bc6f52 = storage.FileType;
storage.fileJpeg#7efe0e = storage.FileType;
storage.fileGif#cae1aadf = storage.FileType;
storage.filePng#a4f63c0 = storage.FileType;
storage.filePdf#ae1e508d = storage.FileType;
storage.fileMp3#528a0677 = storage.FileType;
storage.fileMov#4b09ebbc = storage.FileType;
storage.fileMp4#b3cea0e4 = storage.FileType;
storage.fileWebp#1081464c = storage.FileType;
```

## Used by

### Contained in 2

[`upload.file`](../../constructor/upload.file/README.md) , [`upload.webFile`](../../constructor/upload.webFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
