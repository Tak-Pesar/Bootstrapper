[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WallPaper

# WallPaper

Object contains info on a wallpaper

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WallPaper/](https://tl.liveproto.dev/type/WallPaper/)
* Telegram docs : [core.telegram.org/type/WallPaper](https://core.telegram.org/type/WallPaper)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`wallPaper`](../../constructor/wallPaper/README.md) | `#a437c3ed` | Represents a wallpaper based on an image |
| [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md) | `#e0804116` | Represents a wallpaper only based on colors/gradients |

## Signature

```tl
wallPaper#a437c3ed id:long flags:# creator:flags.0?true default:flags.1?true pattern:flags.3?true dark:flags.4?true access_hash:long slug:string document:Document settings:flags.2?WallPaperSettings = WallPaper;
wallPaperNoFile#e0804116 id:long flags:# default:flags.1?true dark:flags.4?true settings:flags.2?WallPaperSettings = WallPaper;
```

## Used by

### Returned by 3

[`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md) , [`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md)

### Contained in 7

[`account.wallPapers`](../../constructor/account.wallPapers/README.md) , [`channelAdminLogEventActionChangeWallpaper`](../../constructor/channelAdminLogEventActionChangeWallpaper/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`messageActionSetChatWallPaper`](../../constructor/messageActionSetChatWallPaper/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`updatePeerWallpaper`](../../constructor/updatePeerWallpaper/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
