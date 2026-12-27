[Overview](../../README.md) / [Layers](../../layers.md) / Layer 43

# Layer 43

Compared with layer 42

* Date : 2015-12-02
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ed3601f8839077635cf55d1681706b27056edf1c/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 42](../../layer/42/README.md)
* Next : [Layer 44](../../layer/44/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/43/](https://tl.liveproto.dev/layer/43/)

## Methods `+3 ~1`

### Added 3

```diff
+ account.reportPeer#ae189d5f peer:InputPeer reason:ReportReason = Bool;
+ help.getTermsOfService#37d78f83 lang_code:string = help.TermsOfService;
+ messages.reorderStickerSets#9fcfbc30 order:Vector<long> = Bool;
```

[`account.reportPeer`](../../method/account.reportPeer/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md)

### Changed 1

```diff
- messages.getAllStickers#aa3bc868 hash:string = messages.AllStickers;
+ messages.getAllStickers#1c9618b1 hash:int = messages.AllStickers;
```

[`messages.getAllStickers`](../../method/messages.getAllStickers/README.md)

## Constructors `+8 ~1`

### Added 8

```diff
+ help.termsOfService#f1ee3e90 text:string = help.TermsOfService;
+ inputReportReasonOther#e1746d0a text:string = ReportReason;
+ inputReportReasonPornography#2e59d922 = ReportReason;
+ inputReportReasonSpam#58dbcab8 = ReportReason;
+ inputReportReasonViolence#1e22c78d = ReportReason;
+ updateNewStickerSet#688a30aa stickerset:messages.StickerSet = Update;
+ updateStickerSets#43ae3dec = Update;
+ updateStickerSetsOrder#f0dfb451 order:Vector<long> = Update;
```

[`help.termsOfService`](../../constructor/help.termsOfService/README.md) , [`inputReportReasonOther`](../../constructor/inputReportReasonOther/README.md) , [`inputReportReasonPornography`](../../constructor/inputReportReasonPornography/README.md) , [`inputReportReasonSpam`](../../constructor/inputReportReasonSpam/README.md) , [`inputReportReasonViolence`](../../constructor/inputReportReasonViolence/README.md) , [`updateNewStickerSet`](../../constructor/updateNewStickerSet/README.md) , [`updateStickerSets`](../../constructor/updateStickerSets/README.md) , [`updateStickerSetsOrder`](../../constructor/updateStickerSetsOrder/README.md)

### Changed 1

```diff
- messages.allStickers#d51dafdb hash:string sets:Vector<StickerSet> = messages.AllStickers;
+ messages.allStickers#edfd405f hash:int sets:Vector<StickerSet> = messages.AllStickers;
```

[`messages.allStickers`](../../constructor/messages.allStickers/README.md)

## Types `+2`

### Added 2

[`help.TermsOfService`](../../type/help.TermsOfService/README.md) , [`ReportReason`](../../type/ReportReason/README.md)
