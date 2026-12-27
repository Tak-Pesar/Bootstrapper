[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / uploadWallPaper

# account.uploadWallPaper

Create and upload a new wallpaper

```tl
account.uploadWallPaper#e39a8f03 flags:# for_chat:flags.0?true file:InputFile mime_type:string settings:WallPaperSettings = WallPaper;
```

* ID : `#e39a8f03`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.uploadWallPaper/](https://tl.liveproto.dev/method/account.uploadWallPaper/)
* Telegram docs : [core.telegram.org/method/account.uploadWallPaper](https://core.telegram.org/method/account.uploadWallPaper)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `for_chat` | `true` | Flag `flags.0` | Set this flag when uploading wallpapers to be passed to [messages.setChatWallPaper](../../method/messages.setChatWallPaper/README.md) |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | The JPG/PNG wallpaper |
| `mime_type` | `string` | Required | MIME type of uploaded wallpaper |
| `settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Required | Wallpaper settings |

## Result

[`WallPaper`](../../type/WallPaper/README.md)

Constructors that can be returned : [`wallPaper`](../../constructor/wallPaper/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `WALLPAPER_FILE_INVALID` | The specified wallpaper file is invalid |
| 400 | `WALLPAPER_MIME_INVALID` | The specified wallpaper MIME type is invalid |

## Related

[`account.getWallPaper`](../../method/account.getWallPaper/README.md) , [`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.resetWallPapers`](../../method/account.resetWallPapers/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 95](../../layer/95/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Added
