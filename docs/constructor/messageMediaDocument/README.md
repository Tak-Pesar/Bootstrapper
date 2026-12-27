[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaDocument

# messageMediaDocument

Document (video, audio, voice, sticker, any media type except photo)

```tl
messageMediaDocument#52d8ccd9 flags:# nopremium:flags.3?true spoiler:flags.4?true video:flags.6?true round:flags.7?true voice:flags.8?true document:flags.0?Document alt_documents:flags.5?Vector<Document> video_cover:flags.9?Photo video_timestamp:flags.10?int ttl_seconds:flags.2?int = MessageMedia;
```

* ID : `#52d8ccd9`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaDocument/](https://tl.liveproto.dev/constructor/messageMediaDocument/)
* Telegram docs : [core.telegram.org/constructor/messageMediaDocument](https://core.telegram.org/constructor/messageMediaDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `nopremium` | `true` | Flag `flags.3` | Whether this is a normal sticker, if not set this is a premium sticker and a premium sticker animation must be played |
| `spoiler` | `true` | Flag `flags.4` | Whether this media should be hidden behind a spoiler warning |
| `video` | `true` | Flag `flags.6` | Whether this is a video |
| `round` | `true` | Flag `flags.7` | Whether this is a round video |
| `voice` | `true` | Flag `flags.8` | Whether this is a voice message |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.0` | Attached document |
| `alt_documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Optional `flags.5` | Videos only, contains alternative qualities of the video |
| `video_cover` | [`Photo`](../../type/Photo/README.md) | Optional `flags.9` | Custom video cover |
| `video_timestamp` | `int` | Optional `flags.10` | Start playing the video at the specified timestamp (seconds) |
| `ttl_seconds` | `int` | Optional `flags.2` | Time to live of self-destructing document, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the document immediately after it's played; otherwise self-destructs ttl\_seconds after it's played |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 188](../../layer/188/README.md) : Changed
* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
