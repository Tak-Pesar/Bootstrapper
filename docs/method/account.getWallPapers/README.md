[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getWallPapers

# account.getWallPapers

Returns a list of available wallpapers

```tl
account.getWallPapers#7967d36 hash:long = account.WallPapers;
```

* ID : `#07967d36`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getWallPapers/](https://tl.liveproto.dev/method/account.getWallPapers/)
* Telegram docs : [core.telegram.org/method/account.getWallPapers](https://core.telegram.org/method/account.getWallPapers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.WallPapers`](../../type/account.WallPapers/README.md)

Constructors that can be returned : [`account.wallPapersNotModified`](../../constructor/account.wallPapersNotModified/README.md) , [`account.wallPapers`](../../constructor/account.wallPapers/README.md)

## Related

[`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
