[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / prepaidGiveaway

# prepaidGiveaway

Contains info about a prepaid giveaway

```tl
prepaidGiveaway#b2539d54 id:long months:int quantity:int date:int = PrepaidGiveaway;
```

* ID : `#b2539d54`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/prepaidGiveaway/](https://tl.liveproto.dev/constructor/prepaidGiveaway/)
* Telegram docs : [core.telegram.org/constructor/prepaidGiveaway](https://core.telegram.org/constructor/prepaidGiveaway)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Prepaid giveaway ID |
| `months` | `int` | Required | Duration in months of each gifted Telegram Premium subscription |
| `quantity` | `int` | Required | Number of given away Telegram Premium subscriptions |
| `date` | `int` | Required | Payment date |

## Type

[`PrepaidGiveaway`](../../type/PrepaidGiveaway/README.md)

Other constructors of this type : [`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md)

## Related

[`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`messageActionGiveawayLaunch`](../../constructor/messageActionGiveawayLaunch/README.md) , [`messageActionGiveawayResults`](../../constructor/messageActionGiveawayResults/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`starsGiveawayWinnersOption`](../../constructor/starsGiveawayWinnersOption/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
