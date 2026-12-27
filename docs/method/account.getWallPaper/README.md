[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getWallPaper

# account.getWallPaper

Get info about a certain wallpaper

```tl
account.getWallPaper#fc8ddbea wallpaper:InputWallPaper = WallPaper;
```

* ID : `#fc8ddbea`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getWallPaper/](https://tl.liveproto.dev/method/account.getWallPaper/)
* Telegram docs : [core.telegram.org/method/account.getWallPaper](https://core.telegram.org/method/account.getWallPaper)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `wallpaper` | [`InputWallPaper`](../../type/InputWallPaper/README.md) | Required | The wallpaper to get info about |

## Result

[`WallPaper`](../../type/WallPaper/README.md)

Constructors that can be returned : [`wallPaper`](../../constructor/wallPaper/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `WALLPAPER_INVALID` | The specified wallpaper is invalid |

## Related

[`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
