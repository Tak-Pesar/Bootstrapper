[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsSubscriptionPricing

# starsSubscriptionPricing

Pricing of a Telegram Star subscription

```tl
starsSubscriptionPricing#5416d58 period:int amount:long = StarsSubscriptionPricing;
```

* ID : `#05416d58`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsSubscriptionPricing/](https://tl.liveproto.dev/constructor/starsSubscriptionPricing/)
* Telegram docs : [core.telegram.org/constructor/starsSubscriptionPricing](https://core.telegram.org/constructor/starsSubscriptionPricing)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `period` | `int` | Required | The user should pay amount stars every period seconds to gain and maintain access to the channel. Currently the only allowed subscription period is 30\*24\*60\*60, i.e. the user will be debited amount stars every month |
| `amount` | `long` | Required | Price of the subscription in Telegram Stars |

## Type

[`StarsSubscriptionPricing`](../../type/StarsSubscriptionPricing/README.md)

## Related

[`starsSubscription`](../../constructor/starsSubscription/README.md) , [`updateBotStarsSubscription`](../../constructor/updateBotStarsSubscription/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md) , [`starsRating`](../../constructor/starsRating/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Added
