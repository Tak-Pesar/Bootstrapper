[Overview](../../README.md) / [Layers](../../layers.md) / Layer 29

# Layer 29

Compared with layer 28

* Date : 2015-05-11
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cfb0de69f0c0a57b29b56a48f92bad672576b948/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 28](../../layer/28/README.md)
* Next : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/29/](https://tl.liveproto.dev/layer/29/)

## Methods `+3`

### Added 3

```diff
+ messages.getStickerSet#2619a90e stickerset:InputStickerSet = messages.StickerSet;
+ messages.installStickerSet#efbbfae9 stickerset:InputStickerSet = Bool;
+ messages.uninstallStickerSet#f96e55de stickerset:InputStickerSet = Bool;
```

[`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.uninstallStickerSet`](../../method/messages.uninstallStickerSet/README.md)

## Constructors `+5 ~2`

### Added 5

```diff
+ inputStickerSetEmpty#ffb62b95 = InputStickerSet;
+ inputStickerSetID#9de7a269 id:long access_hash:long = InputStickerSet;
+ inputStickerSetShortName#861cc8a0 short_name:string = InputStickerSet;
+ messages.stickerSet#b60a24a6 set:StickerSet packs:Vector<StickerPack> documents:Vector<Document> = messages.StickerSet;
+ stickerSet#a7a43b17 id:long access_hash:long title:string short_name:string = StickerSet;
```

[`inputStickerSetEmpty`](../../constructor/inputStickerSetEmpty/README.md) , [`inputStickerSetID`](../../constructor/inputStickerSetID/README.md) , [`inputStickerSetShortName`](../../constructor/inputStickerSetShortName/README.md) , [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

### Changed 2

```diff
- documentAttributeSticker#994c9882 alt:string = DocumentAttribute;
+ documentAttributeSticker#3a556302 alt:string stickerset:InputStickerSet = DocumentAttribute;
- messages.allStickers#dcef3102 hash:string packs:Vector<StickerPack> documents:Vector<Document> = messages.AllStickers;
+ messages.allStickers#5ce352ec hash:string packs:Vector<StickerPack> sets:Vector<StickerSet> documents:Vector<Document> = messages.AllStickers;
```

[`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md)

## Types `+3`

### Added 3

[`InputStickerSet`](../../type/InputStickerSet/README.md) , [`messages.StickerSet`](../../type/messages.StickerSet/README.md) , [`StickerSet`](../../type/StickerSet/README.md)
