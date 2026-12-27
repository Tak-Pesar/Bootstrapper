[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / searchStickers

# messages.searchStickers

Search for stickers using AI-powered keyword search

```tl
messages.searchStickers#29b1c66a flags:# emojis:flags.0?true q:string emoticon:string lang_code:Vector<string> offset:int limit:int hash:long = messages.FoundStickers;
```

* ID : `#29b1c66a`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.searchStickers/](https://tl.liveproto.dev/method/messages.searchStickers/)
* Telegram docs : [core.telegram.org/method/messages.searchStickers](https://core.telegram.org/method/messages.searchStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `emojis` | `true` | Flag `flags.0` | If set, returns custom emoji stickers |
| `q` | `string` | Required | The search term |
| `emoticon` | `string` | Required | Space-separated list of emojis to search for |
| `lang_code` | `Vector<string>` | Required | List of possible IETF language tags of the user's input language; may be empty if unknown |
| `offset` | `int` | Required | Offset for pagination |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here. The hash may be generated locally by using the ids of the returned or stored sticker documents |

## Result

[`messages.FoundStickers`](../../type/messages.FoundStickers/README.md)

Constructors that can be returned : [`messages.foundStickersNotModified`](../../constructor/messages.foundStickersNotModified/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md)

## Related

[`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
