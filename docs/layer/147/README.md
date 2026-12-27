[Overview](../../README.md) / [Layers](../../layers.md) / Layer 147

# Layer 147

Compared with layer 146

* Date : 2022-09-26
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/7ccaaf3b706b03fbafb7daec0d1cb5d595c0aa1b/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 146](../../layer/146/README.md)
* Next : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/147/](https://tl.liveproto.dev/layer/147/)

The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer : telegramdesktop/tdesktop , tdlib/td

## Constructors `+1 ~2 -1`

### Added 1

```diff
+ stickerKeyword#fcfeb29c document_id:long keyword:Vector<string> = StickerKeyword;
```

[`stickerKeyword`](../../constructor/stickerKeyword/README.md)

### Changed 2

```diff
- messages.stickerSet#b60a24a6 set:StickerSet packs:Vector<StickerPack> documents:Vector<Document> = messages.StickerSet;
+ messages.stickerSet#6e153f16 set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = messages.StickerSet;
- stickerSetFullCovered#1aed5ee5 set:StickerSet packs:Vector<StickerPack> documents:Vector<Document> = StickerSetCovered;
+ stickerSetFullCovered#40d13c0e set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = StickerSetCovered;
```

[`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md)

### Removed 1

```diff
- null#56730bcc = Null;
```

[`null`](../../constructor/null/README.md)

## Types `+1 -1`

### Added 1

[`StickerKeyword`](../../type/StickerKeyword/README.md)

### Removed 1

[`Null`](../../type/Null/README.md)
