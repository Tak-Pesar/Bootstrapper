[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / installWallPaper

# account.installWallPaper

Install wallpaper

```tl
account.installWallPaper#feed5769 wallpaper:InputWallPaper settings:WallPaperSettings = Bool;
```

* ID : `#feed5769`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.installWallPaper/](https://tl.liveproto.dev/method/account.installWallPaper/)
* Telegram docs : [core.telegram.org/method/account.installWallPaper](https://core.telegram.org/method/account.installWallPaper)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `wallpaper` | [`InputWallPaper`](../../type/InputWallPaper/README.md) | Required | Wallpaper to install |
| `settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Required | Wallpaper settings |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `WALLPAPER_INVALID` | The specified wallpaper is invalid |

## Related

[`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md)

## Layer history

* [Layer 95](../../layer/95/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Added
