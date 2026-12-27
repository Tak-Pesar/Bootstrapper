[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaGiveawayResults

# messageMediaGiveawayResults

A giveaway with public winners has finished, this constructor contains info about the winners

```tl
messageMediaGiveawayResults#ceaa3ea1 flags:# only_new_subscribers:flags.0?true refunded:flags.2?true channel_id:long additional_peers_count:flags.3?int launch_msg_id:int winners_count:int unclaimed_count:int winners:Vector<long> months:flags.4?int stars:flags.5?long prize_description:flags.1?string until_date:int = MessageMedia;
```

* ID : `#ceaa3ea1`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaGiveawayResults/](https://tl.liveproto.dev/constructor/messageMediaGiveawayResults/)
* Telegram docs : [core.telegram.org/constructor/messageMediaGiveawayResults](https://core.telegram.org/constructor/messageMediaGiveawayResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `only_new_subscribers` | `true` | Flag `flags.0` | If set, only new subscribers starting from the giveaway creation date participated in the giveaway |
| `refunded` | `true` | Flag `flags.2` | If set, the giveaway was canceled and was fully refunded |
| `channel_id` | `long` | Required | ID of the channel/supergroup that was automatically boosted by the winners of the giveaway for duration of the Premium subscription |
| `additional_peers_count` | `int` | Optional `flags.3` | Number of other channels that participated in the giveaway |
| `launch_msg_id` | `int` | Required | Identifier of the message with the giveaway in channel\_id |
| `winners_count` | `int` | Required | Total number of winners in the giveaway |
| `unclaimed_count` | `int` | Required | Number of not-yet-claimed prizes |
| `winners` | `Vector<long>` | Required | Up to 100 user identifiers of the winners of the giveaway |
| `months` | `int` | Optional `flags.4` | Duration in months of each Telegram Premium subscription in the giveaway |
| `stars` | `long` | Optional `flags.5` | For Telegram Star giveaways, the total number of Telegram Stars being given away |
| `prize_description` | `string` | Optional `flags.1` | Can contain a textual description of additional giveaway prizes |
| `until_date` | `int` | Required | Point in time (Unix timestamp) when the winners were selected. May be bigger than winners selection date specified in initial parameters of the giveaway |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageActionGiveawayResults`](../../constructor/messageActionGiveawayResults/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 168](../../layer/168/README.md) : Added
