[Overview](../../README.md) / [Layers](../../layers.md) / Layer 9

# Layer 9

Compared with layer 8

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/9.json)
* Files : `9.json`
* Previous : [Layer 8](../../layer/8/README.md)
* Next : [Layer 10](../../layer/10/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/9/](https://tl.liveproto.dev/layer/9/)

## Methods `+3 -1`

### Added 3

```diff
+ initConnection#69796de9 {X:Type} api_id:int device_model:string system_version:string app_version:string lang_code:string query:!X = X;
+ invokeWithLayer9#76715a63 {X:Type} query:!X = X;
+ upload.saveBigFilePart#de7b673d file_id:long file_part:int file_total_parts:int bytes:bytes = Bool;
```

[`initConnection`](../../method/initConnection/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

### Removed 1

```diff
- invokeWithLayer8#e9abd9fd {X:Type} query:!X = X;
```

## Constructors `+2`

### Added 2

```diff
+ inputEncryptedFileBigUploaded#2dc173c8 id:long parts:int key_fingerprint:int = InputEncryptedFile;
+ inputFileBig#fa4f0bb5 id:long parts:int name:string = InputFile;
```

[`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) , [`inputFileBig`](../../constructor/inputFileBig/README.md)
