[Overview](../../README.md) / [Layers](../../layers.md) / Layer 70

# Layer 70

Compared with layer 69

* Date : 2017-07-23
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cf02a4cc3173871a6dbb2bb1725ded2f4a5c0e42/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 69](../../layer/69/README.md)
* Next : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/70/](https://tl.liveproto.dev/layer/70/)

Layer 69 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+2 ~1`

### Added 2

```diff
+ messages.sendScreenshotNotification#c97df020 peer:InputPeer reply_to_msg_id:int random_id:long = Updates;
+ upload.getCdnFileHashes#f715c87b file_token:bytes offset:int = Vector<CdnFileHash>;
```

[`messages.sendScreenshotNotification`](../../method/messages.sendScreenshotNotification/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md)

### Changed 1

```diff
- upload.reuploadCdnFile#2e7a2020 file_token:bytes request_token:bytes = Bool;
+ upload.reuploadCdnFile#1af91c09 file_token:bytes request_token:bytes = Vector<CdnFileHash>;
```

[`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md)

## Constructors `+2 ~11 -1`

### Added 2

```diff
+ cdnFileHash#77eec38f offset:int limit:int hash:bytes = CdnFileHash;
+ messageActionScreenshotTaken#4792929b = MessageAction;
```

[`messageActionScreenshotTaken`](../../constructor/messageActionScreenshotTaken/README.md)

### Changed 11

```diff
- inputMediaDocument#1a77f29c id:InputDocument caption:string = InputMedia;
+ inputMediaDocument#5acb668e flags:# id:InputDocument caption:string ttl_seconds:flags.0?int = InputMedia;
- inputMediaDocumentExternal#e5e9607c url:string caption:string = InputMedia;
+ inputMediaDocumentExternal#b6f74335 flags:# url:string caption:string ttl_seconds:flags.0?int = InputMedia;
- inputMediaPhoto#e9bfb4f3 id:InputPhoto caption:string = InputMedia;
+ inputMediaPhoto#81fa373a flags:# id:InputPhoto caption:string ttl_seconds:flags.0?int = InputMedia;
- inputMediaPhotoExternal#b55f4f18 url:string caption:string = InputMedia;
+ inputMediaPhotoExternal#922aec1 flags:# url:string caption:string ttl_seconds:flags.0?int = InputMedia;
- inputMediaUploadedDocument#d070f1e9 flags:# file:InputFile mime_type:string attributes:Vector<DocumentAttribute> caption:string stickers:flags.0?Vector<InputDocument> = InputMedia;
+ inputMediaUploadedDocument#e39621fd flags:# nosound_video:flags.3?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> caption:string stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
- inputMediaUploadedPhoto#630c9af1 flags:# file:InputFile caption:string stickers:flags.0?Vector<InputDocument> = InputMedia;
+ inputMediaUploadedPhoto#2f37e231 flags:# file:InputFile caption:string stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
- message#c09be45f flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int = Message;
+ message#90dddc11 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string = Message;
- messageFwdHeader#c786ddcb flags:# from_id:flags.0?int date:int channel_id:flags.1?int channel_post:flags.2?int = MessageFwdHeader;
+ messageFwdHeader#fadff4ac flags:# from_id:flags.0?int date:int channel_id:flags.1?int channel_post:flags.2?int post_author:flags.3?string = MessageFwdHeader;
- messageMediaDocument#f3e02ea8 document:Document caption:string = MessageMedia;
+ messageMediaDocument#7c4414d3 flags:# document:flags.0?Document caption:flags.1?string ttl_seconds:flags.2?int = MessageMedia;
- messageMediaPhoto#3d8ce53d photo:Photo caption:string = MessageMedia;
+ messageMediaPhoto#b5223b0f flags:# photo:flags.0?Photo caption:flags.1?string ttl_seconds:flags.2?int = MessageMedia;
- upload.fileCdnRedirect#1508485a dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes = upload.File;
+ upload.fileCdnRedirect#ea52fe5a dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes cdn_file_hashes:Vector<CdnFileHash> = upload.File;
```

[`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`message`](../../constructor/message/README.md) , [`messageFwdHeader`](../../constructor/messageFwdHeader/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md)

### Removed 1

```diff
- inputMediaUploadedThumbDocument#50d88cae flags:# file:InputFile thumb:InputFile mime_type:string attributes:Vector<DocumentAttribute> caption:string stickers:flags.0?Vector<InputDocument> = InputMedia;
```

## Types `+1`

### Added 1

`CdnFileHash`
