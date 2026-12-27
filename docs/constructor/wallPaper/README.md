[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / wallPaper

# wallPaper

Represents a wallpaper based on an image

```tl
wallPaper#a437c3ed id:long flags:# creator:flags.0?true default:flags.1?true pattern:flags.3?true dark:flags.4?true access_hash:long slug:string document:Document settings:flags.2?WallPaperSettings = WallPaper;
```

* ID : `#a437c3ed`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/wallPaper/](https://tl.liveproto.dev/constructor/wallPaper/)
* Telegram docs : [core.telegram.org/constructor/wallPaper](https://core.telegram.org/constructor/wallPaper)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Identifier |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether we created this wallpaper |
| `default` | `true` | Flag `flags.1` | Whether this is the default wallpaper |
| `pattern` | `true` | Flag `flags.3` | Whether this is a pattern wallpaper |
| `dark` | `true` | Flag `flags.4` | Whether this wallpaper should be used in dark mode |
| `access_hash` | `long` | Required | Access hash |
| `slug` | `string` | Required | Unique wallpaper ID, used when generating wallpaper links or importing wallpaper links |
| `document` | [`Document`](../../type/Document/README.md) | Required | The actual wallpaper |
| `settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Optional `flags.2` | Info on how to generate the wallpaper, according to these instructions |

## Type

[`WallPaper`](../../type/WallPaper/README.md)

Other constructors of this type : [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md)

## Related

[`inputWallPaper`](../../constructor/inputWallPaper/README.md) , [`wallPaperSettings`](../../constructor/wallPaperSettings/README.md) , [`inputWallPaperSlug`](../../constructor/inputWallPaperSlug/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md) , [`inputWallPaperNoFile`](../../constructor/inputWallPaperNoFile/README.md) , [`messageActionSetChatWallPaper`](../../constructor/messageActionSetChatWallPaper/README.md)

## Layer history

* [Layer 95](../../layer/95/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
