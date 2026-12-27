[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getMultiWallPapers

# account.getMultiWallPapers

Get info about multiple wallpapers

```tl
account.getMultiWallPapers#65ad71dc wallpapers:Vector<InputWallPaper> = Vector<WallPaper>;
```

* ID : `#65ad71dc`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getMultiWallPapers/](https://tl.liveproto.dev/method/account.getMultiWallPapers/)
* Telegram docs : [core.telegram.org/method/account.getMultiWallPapers](https://core.telegram.org/method/account.getMultiWallPapers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `wallpapers` | `Vector<`[`InputWallPaper`](../../type/InputWallPaper/README.md)`>` | Required | Wallpapers to fetch info about |

## Result

`Vector<`[`WallPaper`](../../type/WallPaper/README.md)`>`

Constructors that can be returned : [`wallPaper`](../../constructor/wallPaper/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `WALLPAPER_INVALID` | The specified wallpaper is invalid |

## Related

[`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
