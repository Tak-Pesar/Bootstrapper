[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaPoll

# messageMediaPoll

Poll

```tl
messageMediaPoll#773f4e66 flags:# poll:Poll results:PollResults attached_media:flags.0?MessageMedia = MessageMedia;
```

* ID : `#773f4e66`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaPoll/](https://tl.liveproto.dev/constructor/messageMediaPoll/)
* Telegram docs : [core.telegram.org/constructor/messageMediaPoll](https://core.telegram.org/constructor/messageMediaPoll)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `poll` | [`Poll`](../../type/Poll/README.md) | Required | The poll |
| `results` | [`PollResults`](../../type/PollResults/README.md) | Required | The results of the poll |
| `attached_media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.0` | Optional media attachment displayed alongside the poll |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
