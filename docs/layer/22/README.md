[Overview](../../README.md) / [Layers](../../layers.md) / Layer 22

# Layer 22

Compared with layer 21

* Date : 2015-01-02
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/091bba0fc57d565538e474fcd10da043431d07fc/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 21](../../layer/21/README.md)
* Next : [Layer 23](../../layer/23/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/22/](https://tl.liveproto.dev/layer/22/)

Layer 21 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+3`

### Added 3

```diff
+ account.updateDeviceLocked#38df3532 period:int = Bool;
+ messages.getAllStickers#aa3bc868 hash:string = messages.AllStickers;
+ messages.getStickers#ae22e045 emoticon:string hash:string = messages.Stickers;
```

[`account.updateDeviceLocked`](../../method/account.updateDeviceLocked/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

## Constructors `+11 ~3`

### Added 11

```diff
+ documentAttributeAnimated#11b58939 = DocumentAttribute;
+ documentAttributeAudio#51448e5 duration:int = DocumentAttribute;
+ documentAttributeFilename#15590068 file_name:string = DocumentAttribute;
+ documentAttributeImageSize#6c37c15c w:int h:int = DocumentAttribute;
+ documentAttributeSticker#fb0a5727 = DocumentAttribute;
+ documentAttributeVideo#5910cccb duration:int w:int h:int = DocumentAttribute;
+ messages.allStickers#dcef3102 hash:string packs:Vector<StickerPack> documents:Vector<Document> = messages.AllStickers;
+ messages.allStickersNotModified#e86602c3 = messages.AllStickers;
+ messages.stickers#8a8ecd32 hash:string stickers:Vector<Document> = messages.Stickers;
+ messages.stickersNotModified#f1749a22 = messages.Stickers;
+ stickerPack#12b299d4 emoticon:string documents:Vector<long> = StickerPack;
```

[`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.stickersNotModified`](../../constructor/messages.stickersNotModified/README.md) , [`stickerPack`](../../constructor/stickerPack/README.md)

### Changed 3

```diff
- document#9efc6326 id:long access_hash:long user_id:int date:int file_name:string mime_type:string size:int thumb:PhotoSize dc_id:int = Document;
+ document#f9a39f4f id:long access_hash:long date:int mime_type:string size:int thumb:PhotoSize dc_id:int attributes:Vector<DocumentAttribute> = Document;
- inputMediaUploadedDocument#34e794bd file:InputFile file_name:string mime_type:string = InputMedia;
+ inputMediaUploadedDocument#ffe76b78 file:InputFile mime_type:string attributes:Vector<DocumentAttribute> = InputMedia;
- inputMediaUploadedThumbDocument#3e46de5d file:InputFile thumb:InputFile file_name:string mime_type:string = InputMedia;
+ inputMediaUploadedThumbDocument#41481486 file:InputFile thumb:InputFile mime_type:string attributes:Vector<DocumentAttribute> = InputMedia;
```

[`document`](../../constructor/document/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md)

## Types `+4`

### Added 4

[`DocumentAttribute`](../../type/DocumentAttribute/README.md) , [`messages.AllStickers`](../../type/messages.AllStickers/README.md) , [`messages.Stickers`](../../type/messages.Stickers/README.md) , [`StickerPack`](../../type/StickerPack/README.md)
