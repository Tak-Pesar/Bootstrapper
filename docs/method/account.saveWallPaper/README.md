[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveWallPaper

# account.saveWallPaper

Install/uninstall wallpaper

```tl
account.saveWallPaper#6c5a5b37 wallpaper:InputWallPaper unsave:Bool settings:WallPaperSettings = Bool;
```

* ID : `#6c5a5b37`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveWallPaper/](https://tl.liveproto.dev/method/account.saveWallPaper/)
* Telegram docs : [core.telegram.org/method/account.saveWallPaper](https://core.telegram.org/method/account.saveWallPaper)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `wallpaper` | [`InputWallPaper`](../../type/InputWallPaper/README.md) | Required | Wallpaper to install or uninstall |
| `unsave` | [`Bool`](../../type/Bool/README.md) | Required | Uninstall wallpaper? |
| `settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Required | Wallpaper settings |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `WALLPAPER_INVALID` | The specified wallpaper is invalid |

## Related

[`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md)

## Layer history

* [Layer 95](../../layer/95/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Added
