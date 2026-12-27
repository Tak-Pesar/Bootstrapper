[Overview](../../README.md) / [Layers](../../layers.md) / Layer 22

# Layer 22

Compared with layer 20

* Date : 2015-01-02
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/091bba0fc57d565538e474fcd10da043431d07fc/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 20](../../layer/20/README.md)
* Next : [Layer 25](../../layer/25/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/22/](https://tl.liveproto.dev/layer/22/)

## Methods `+2`

### Added 2

```diff
+ messages.getAllStickers#aa3bc868 hash:string = messages.AllStickers;
+ photos.deletePhotos#87cf7f2f id:Vector<InputPhoto> = Vector<long>;
```

[`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`photos.deletePhotos`](../../method/photos.deletePhotos/README.md)

## Constructors `+9 ~3`

### Added 9

```diff
+ documentAttributeAnimated#11b58939 = DocumentAttribute;
+ documentAttributeAudio#51448e5 duration:int = DocumentAttribute;
+ documentAttributeFilename#15590068 file_name:string = DocumentAttribute;
+ documentAttributeImageSize#6c37c15c w:int h:int = DocumentAttribute;
+ documentAttributeSticker#fb0a5727 = DocumentAttribute;
+ documentAttributeVideo#5910cccb duration:int w:int h:int = DocumentAttribute;
+ messages.allStickers#dcef3102 hash:string packs:Vector<StickerPack> documents:Vector<Document> = messages.AllStickers;
+ messages.allStickersNotModified#e86602c3 = messages.AllStickers;
+ stickerPack#12b299d4 emoticon:string documents:Vector<long> = StickerPack;
```

[`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`stickerPack`](../../constructor/stickerPack/README.md)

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

## Types `+3`

### Added 3

[`DocumentAttribute`](../../type/DocumentAttribute/README.md) , [`messages.AllStickers`](../../type/messages.AllStickers/README.md) , [`StickerPack`](../../type/StickerPack/README.md)
