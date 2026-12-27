[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaWidget

# messageMediaWidget

```tl
messageMediaWidget#2238f214 flags:# is_copy:flags.0?true can_query:flags.1?true background_query:flags.2?true width:int height:int payload:bytes public_data:flags.3?string public_data_hash:flags.3?long chat_data:flags.4?string widget_id:flags.5?long = MessageMedia;
```

* ID : `#2238f214`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaWidget/](https://tl.liveproto.dev/constructor/messageMediaWidget/)
* Telegram docs : [core.telegram.org/constructor/messageMediaWidget](https://core.telegram.org/constructor/messageMediaWidget)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `is_copy` | `true` | Flag `flags.0` |  |
| `can_query` | `true` | Flag `flags.1` |  |
| `background_query` | `true` | Flag `flags.2` |  |
| `width` | `int` | Required |  |
| `height` | `int` | Required |  |
| `payload` | `bytes` | Required |  |
| `public_data` | `string` | Optional `flags.3` |  |
| `public_data_hash` | `long` | Optional `flags.3` |  |
| `chat_data` | `string` | Optional `flags.4` |  |
| `widget_id` | `long` | Optional `flags.5` |  |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md)

## Related

[`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
