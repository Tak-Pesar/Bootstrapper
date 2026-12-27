[Overview](../../README.md) / [Layers](../../layers.md) / Layer 32

# Layer 32

Compared with layer 31

* Date : 2015-06-28
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/405dfbebaeb635470941e90d46ded9a13a6388ff/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 31](../../layer/31/README.md)
* Next : [Layer 33](../../layer/33/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/32/](https://tl.liveproto.dev/layer/32/)

## Methods `~1`

### Changed 1

```diff
- messages.installStickerSet#efbbfae9 stickerset:InputStickerSet = Bool;
+ messages.installStickerSet#7b30c3a6 stickerset:InputStickerSet disabled:Bool = Bool;
```

[`messages.installStickerSet`](../../method/messages.installStickerSet/README.md)

## Constructors `~3`

### Changed 3

```diff
- documentAttributeAudio#51448e5 duration:int = DocumentAttribute;
+ documentAttributeAudio#ded218e0 duration:int title:string performer:string = DocumentAttribute;
- messages.allStickers#5ce352ec hash:string packs:Vector<StickerPack> sets:Vector<StickerSet> documents:Vector<Document> = messages.AllStickers;
+ messages.allStickers#d51dafdb hash:string sets:Vector<StickerSet> = messages.AllStickers;
- stickerSet#a7a43b17 id:long access_hash:long title:string short_name:string = StickerSet;
+ stickerSet#cd303b41 flags:# id:long access_hash:long title:string short_name:string count:int hash:int = StickerSet;
```

[`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)
