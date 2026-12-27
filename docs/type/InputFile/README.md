[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputFile

# InputFile

Defines a file uploaded by the client

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputFile/](https://tl.liveproto.dev/type/InputFile/)
* Telegram docs : [core.telegram.org/type/InputFile](https://core.telegram.org/type/InputFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputFile`](../../constructor/inputFile/README.md) | `#f52ff27f` | Defines a file saved in parts using the method upload.saveFilePart |
| [`inputFileBig`](../../constructor/inputFileBig/README.md) | `#fa4f0bb5` | Assigns a big file (over 10 MB in size), saved in part using the method upload.saveBigFilePart |
| [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md) | `#62dc8b48` | Used to edit the thumbnail/static preview of a story, see here for more info on the full flow |

## Signature

```tl
inputFile#f52ff27f id:long parts:int name:string md5_checksum:string = InputFile;
inputFileBig#fa4f0bb5 id:long parts:int name:string = InputFile;
inputFileStoryDocument#62dc8b48 id:InputDocument = InputFile;
```

## Used by

### Accepted by 8

[`account.uploadRingtone`](../../method/account.uploadRingtone/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`messages.initHistoryImport`](../../method/messages.initHistoryImport/README.md) , [`messages.transcribeAudioFile`](../../method/messages.transcribeAudioFile/README.md) , [`phone.saveCallLog`](../../method/phone.saveCallLog/README.md) , [`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md)

### Contained in 3

[`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
