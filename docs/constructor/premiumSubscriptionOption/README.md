[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / premiumSubscriptionOption

# premiumSubscriptionOption

Describes a Telegram Premium subscription option

```tl
premiumSubscriptionOption#5f2d1df2 flags:# current:flags.1?true can_purchase_upgrade:flags.2?true transaction:flags.3?string months:int currency:string amount:long bot_url:string store_product:flags.0?string = PremiumSubscriptionOption;
```

* ID : `#5f2d1df2`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/premiumSubscriptionOption/](https://tl.liveproto.dev/constructor/premiumSubscriptionOption/)
* Telegram docs : [core.telegram.org/constructor/premiumSubscriptionOption](https://core.telegram.org/constructor/premiumSubscriptionOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `current` | `true` | Flag `flags.1` | Whether this subscription option is currently in use |
| `can_purchase_upgrade` | `true` | Flag `flags.2` | Whether this subscription option can be used to upgrade the existing Telegram Premium subscription. When upgrading Telegram Premium subscriptions bought through stores, make sure that the store transaction ID is equal to transaction, to avoid upgrading someone else's account, if the client is currently logged into multiple accounts |
| `transaction` | `string` | Optional `flags.3` | Identifier of the last in-store transaction for the currently used subscription on the current account |
| `months` | `int` | Required | Duration of subscription in months |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `bot_url` | `string` | Required | Deep link used to initiate payment |
| `store_product` | `string` | Optional `flags.0` | Store product ID, only for official apps |

## Type

[`PremiumSubscriptionOption`](../../type/PremiumSubscriptionOption/README.md)

## Related

[`premiumGiftCodeOption`](../../constructor/premiumGiftCodeOption/README.md) , [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md) , [`starsSubscription`](../../constructor/starsSubscription/README.md) , [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md) , [`messageReportOption`](../../constructor/messageReportOption/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Added
