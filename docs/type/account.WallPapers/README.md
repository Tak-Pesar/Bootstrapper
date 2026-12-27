[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / WallPapers

# account.WallPapers

Wallpapers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.WallPapers/](https://tl.liveproto.dev/type/account.WallPapers/)
* Telegram docs : [core.telegram.org/type/account.WallPapers](https://core.telegram.org/type/account.WallPapers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.wallPapersNotModified`](../../constructor/account.wallPapersNotModified/README.md) | `#1c199183` | No new wallpapers were found |
| [`account.wallPapers`](../../constructor/account.wallPapers/README.md) | `#cdc3858c` | Installed wallpapers |

## Signature

```tl
account.wallPapersNotModified#1c199183 = account.WallPapers;
account.wallPapers#cdc3858c hash:long wallpapers:Vector<WallPaper> = account.WallPapers;
```

## Used by

### Returned by 1

[`account.getWallPapers`](../../method/account.getWallPapers/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
