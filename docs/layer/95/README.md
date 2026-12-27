[Overview](../../README.md) / [Layers](../../layers.md) / Layer 95

# Layer 95

Compared with layer 94

* Date : 2019-03-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/13a9b967e99192d52e2b9663d60a9e25804af362/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 94](../../layer/94/README.md)
* Next : [Layer 96](../../layer/96/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/95/](https://tl.liveproto.dev/layer/95/)

Layer 94 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+4`

### Added 4

```diff
+ account.installWallPaper#feed5769 wallpaper:InputWallPaper settings:WallPaperSettings = Bool;
+ account.resetWallPapers#bb3b9804 = Bool;
+ account.saveWallPaper#6c5a5b37 wallpaper:InputWallPaper unsave:Bool settings:WallPaperSettings = Bool;
+ account.uploadWallPaper#dd853661 file:InputFile mime_type:string settings:WallPaperSettings = WallPaper;
```

[`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md)

## Constructors `+1 ~1`

### Added 1

```diff
+ wallPaperSettings#a12f40b8 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int intensity:flags.3?int = WallPaperSettings;
```

[`wallPaperSettings`](../../constructor/wallPaperSettings/README.md)

### Changed 1

```diff
- wallPaper#f04f8e04 id:long flags:# creator:flags.0?true default:flags.1?true access_hash:long slug:string document:Document = WallPaper;
+ wallPaper#a437c3ed id:long flags:# creator:flags.0?true default:flags.1?true pattern:flags.3?true dark:flags.4?true access_hash:long slug:string document:Document settings:flags.2?WallPaperSettings = WallPaper;
```

[`wallPaper`](../../constructor/wallPaper/README.md)

## Types `+1`

### Added 1

[`WallPaperSettings`](../../type/WallPaperSettings/README.md)
