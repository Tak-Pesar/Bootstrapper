[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputWallPaper

# InputWallPaper

Wallpaper

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputWallPaper/](https://tl.liveproto.dev/type/InputWallPaper/)
* Telegram docs : [core.telegram.org/type/InputWallPaper](https://core.telegram.org/type/InputWallPaper)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputWallPaper`](../../constructor/inputWallPaper/README.md) | `#e630b979` | Wallpaper |
| [`inputWallPaperSlug`](../../constructor/inputWallPaperSlug/README.md) | `#72091c80` | Wallpaper by slug (a unique ID, obtained from a wallpaper link ) |
| [`inputWallPaperNoFile`](../../constructor/inputWallPaperNoFile/README.md) | `#967a462e` | Wallpaper with no file access hash, used for example when deleting (unsave=true) wallpapers using account.saveWallPaper, specifying just the wallpape… |

## Signature

```tl
inputWallPaper#e630b979 id:long access_hash:long = InputWallPaper;
inputWallPaperSlug#72091c80 slug:string = InputWallPaper;
inputWallPaperNoFile#967a462e id:long = InputWallPaper;
```

## Used by

### Accepted by 5

[`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md) , [`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`messages.setChatWallPaper`](../../method/messages.setChatWallPaper/README.md)

### Contained in 1

[`inputThemeSettings`](../../constructor/inputThemeSettings/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
