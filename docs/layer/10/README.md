[Overview](../../README.md) / [Layers](../../layers.md) / Layer 10

# Layer 10

Compared with layer 9

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/10.json)
* Files : `10.json`
* Previous : [Layer 9](../../layer/9/README.md)
* Next : [Layer 11](../../layer/11/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/10/](https://tl.liveproto.dev/layer/10/)

## Methods `+1 -1`

### Added 1

```diff
+ invokeWithLayer10#39620c41 {X:Type} query:!X = X;
```

### Removed 1

```diff
- invokeWithLayer9#76715a63 {X:Type} query:!X = X;
```

## Constructors `+20`

### Added 20

```diff
+ audio#427425e7 id:long access_hash:long user_id:int date:int duration:int size:int dc_id:int = Audio;
+ audioEmpty#586988d8 id:long = Audio;
+ document#9efc6326 id:long access_hash:long user_id:int date:int file_name:string mime_type:string size:int thumb:PhotoSize dc_id:int = Document;
+ documentEmpty#36f8c871 id:long = Document;
+ inputAudio#77d440ff id:long access_hash:long = InputAudio;
+ inputAudioEmpty#d95adc84 = InputAudio;
+ inputAudioFileLocation#74dc404d id:long access_hash:long = InputFileLocation;
+ inputDocument#18798952 id:long access_hash:long = InputDocument;
+ inputDocumentEmpty#72f0eaae = InputDocument;
+ inputDocumentFileLocation#4e45abe9 id:long access_hash:long = InputFileLocation;
+ inputMediaAudio#89938781 id:InputAudio = InputMedia;
+ inputMediaDocument#d184e841 id:InputDocument = InputMedia;
+ inputMediaUploadedAudio#61a6d436 file:InputFile duration:int = InputMedia;
+ inputMediaUploadedDocument#34e794bd file:InputFile file_name:string mime_type:string = InputMedia;
+ inputMediaUploadedThumbDocument#3e46de5d file:InputFile thumb:InputFile file_name:string mime_type:string = InputMedia;
+ messageMediaAudio#c6b68300 audio:Audio = MessageMedia;
+ messageMediaDocument#2fda2204 document:Document = MessageMedia;
+ updateChatParticipantAdd#3a0eeb22 chat_id:int user_id:int inviter_id:int version:int = Update;
+ updateChatParticipantDelete#6e5f8c22 chat_id:int user_id:int version:int = Update;
+ updateDcOptions#8e5e9873 dc_options:Vector<DcOption> = Update;
```

[`document`](../../constructor/document/README.md) , [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md) , [`updateChatParticipantDelete`](../../constructor/updateChatParticipantDelete/README.md) , [`updateDcOptions`](../../constructor/updateDcOptions/README.md)

## Types `+4`

### Added 4

`Audio` , `InputAudio`

[`Document`](../../type/Document/README.md) , [`InputDocument`](../../type/InputDocument/README.md)
