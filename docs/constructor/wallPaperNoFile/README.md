[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / wallPaperNoFile

# wallPaperNoFile

Represents a wallpaper only based on colors/gradients

```tl
wallPaperNoFile#e0804116 id:long flags:# default:flags.1?true dark:flags.4?true settings:flags.2?WallPaperSettings = WallPaper;
```

* ID : `#e0804116`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/wallPaperNoFile/](https://tl.liveproto.dev/constructor/wallPaperNoFile/)
* Telegram docs : [core.telegram.org/constructor/wallPaperNoFile](https://core.telegram.org/constructor/wallPaperNoFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Wallpaper ID |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `default` | `true` | Flag `flags.1` | Whether this is the default wallpaper |
| `dark` | `true` | Flag `flags.4` | Whether this wallpaper should be used in dark mode |
| `settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Optional `flags.2` | Info on how to generate the wallpaper |

## Type

[`WallPaper`](../../type/WallPaper/README.md)

Other constructors of this type : [`wallPaper`](../../constructor/wallPaper/README.md)

## Related

[`inputWallPaperNoFile`](../../constructor/inputWallPaperNoFile/README.md) , [`wallPaper`](../../constructor/wallPaper/README.md) , [`inputWallPaper`](../../constructor/inputWallPaper/README.md) , [`wallPaperSettings`](../../constructor/wallPaperSettings/README.md) , [`inputWallPaperSlug`](../../constructor/inputWallPaperSlug/README.md) , [`messageActionSetChatWallPaper`](../../constructor/messageActionSetChatWallPaper/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`fileHash`](../../constructor/fileHash/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Added
