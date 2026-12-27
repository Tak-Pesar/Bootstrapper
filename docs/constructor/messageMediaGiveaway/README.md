[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaGiveaway

# messageMediaGiveaway

Contains info about a giveaway, see here for more info

```tl
messageMediaGiveaway#aa073beb flags:# only_new_subscribers:flags.0?true winners_are_visible:flags.2?true channels:Vector<long> countries_iso2:flags.1?Vector<string> prize_description:flags.3?string quantity:int months:flags.4?int stars:flags.5?long until_date:int = MessageMedia;
```

* ID : `#aa073beb`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaGiveaway/](https://tl.liveproto.dev/constructor/messageMediaGiveaway/)
* Telegram docs : [core.telegram.org/constructor/messageMediaGiveaway](https://core.telegram.org/constructor/messageMediaGiveaway)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `only_new_subscribers` | `true` | Flag `flags.0` | If set, only new subscribers starting from the giveaway creation date will be able to participate to the giveaway |
| `winners_are_visible` | `true` | Flag `flags.2` | If set, giveaway winners are public and will be listed in a [messageMediaGiveawayResults](../../constructor/messageMediaGiveawayResults/README.md) message that will be automatically sent to the channel once the giveaway ends |
| `channels` | `Vector<long>` | Required | The channels that the user must join to participate in the giveaway |
| `countries_iso2` | `Vector<string>` | Optional `flags.1` | If set, only users residing in these countries can participate in the giveaway, (specified as a list of two-letter ISO 3166-1 alpha-2 country codes); otherwise there are no country-based limitations |
| `prize_description` | `string` | Optional `flags.3` | Can contain a textual description of additional giveaway prizes |
| `quantity` | `int` | Required | Number of Telegram Premium subscriptions given away |
| `months` | `int` | Optional `flags.4` | Duration in months of each Telegram Premium subscription in the giveaway |
| `stars` | `long` | Optional `flags.5` | For Telegram Star giveaways, the total number of Telegram Stars being given away |
| `until_date` | `int` | Required | The end date of the giveaway |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Added
