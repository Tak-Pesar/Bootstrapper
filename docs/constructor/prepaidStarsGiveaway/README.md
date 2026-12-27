[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / prepaidStarsGiveaway

# prepaidStarsGiveaway

Contains info about a prepaid Telegram Star giveaway

```tl
prepaidStarsGiveaway#9a9d77e0 id:long stars:long quantity:int boosts:int date:int = PrepaidGiveaway;
```

* ID : `#9a9d77e0`
* Schema : API , Layer 233
* Added : [Layer 187](../../layer/187/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/prepaidStarsGiveaway/](https://tl.liveproto.dev/constructor/prepaidStarsGiveaway/)
* Telegram docs : [core.telegram.org/constructor/prepaidStarsGiveaway](https://core.telegram.org/constructor/prepaidStarsGiveaway)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Prepaid giveaway ID |
| `stars` | `long` | Required | Number of given away Telegram Stars |
| `quantity` | `int` | Required | Number of giveaway winners |
| `boosts` | `int` | Required | Number of boosts the channel will gain by launching the giveaway |
| `date` | `int` | Required | When was the giveaway paid for |

## Type

[`PrepaidGiveaway`](../../type/PrepaidGiveaway/README.md)

Other constructors of this type : [`prepaidGiveaway`](../../constructor/prepaidGiveaway/README.md)

## Related

[`prepaidGiveaway`](../../constructor/prepaidGiveaway/README.md) , [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`starsGiveawayWinnersOption`](../../constructor/starsGiveawayWinnersOption/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md) , [`starsRating`](../../constructor/starsRating/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Added
