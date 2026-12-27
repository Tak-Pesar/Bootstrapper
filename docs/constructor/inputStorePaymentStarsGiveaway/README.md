[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStorePaymentStarsGiveaway

# inputStorePaymentStarsGiveaway

Used to pay for a star giveaway, see here for more info

```tl
inputStorePaymentStarsGiveaway#751f08fa flags:# only_new_subscribers:flags.0?true winners_are_visible:flags.3?true stars:long boost_peer:InputPeer additional_peers:flags.1?Vector<InputPeer> countries_iso2:flags.2?Vector<string> prize_description:flags.4?string random_id:long until_date:int currency:string amount:long users:int = InputStorePaymentPurpose;
```

* ID : `#751f08fa`
* Schema : API , Layer 233
* Added : [Layer 187](../../layer/187/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStorePaymentStarsGiveaway/](https://tl.liveproto.dev/constructor/inputStorePaymentStarsGiveaway/)
* Telegram docs : [core.telegram.org/constructor/inputStorePaymentStarsGiveaway](https://core.telegram.org/constructor/inputStorePaymentStarsGiveaway)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `only_new_subscribers` | `true` | Flag `flags.0` | If set, only new subscribers starting from the giveaway creation date will be able to participate to the giveaway |
| `winners_are_visible` | `true` | Flag `flags.3` | If set, giveaway winners are public and will be listed in a [messageMediaGiveawayResults](../../constructor/messageMediaGiveawayResults/README.md) message that will be automatically sent to the channel once the giveaway ends |
| `stars` | `long` | Required | Total number of Telegram Stars being given away (each user will receive stars/users stars) |
| `boost_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel/supergroup starting the giveaway, that the user must join to participate, that will receive the giveaway boosts; see here for more info on giveaways |
| `additional_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Optional `flags.1` | Additional channels that the user must join to participate to the giveaway can be specified here |
| `countries_iso2` | `Vector<string>` | Optional `flags.2` | The set of users that can participate to the giveaway can be restricted by passing here an explicit whitelist of up to giveaway\_countries\_max countries, specified as two-letter ISO 3166-1 alpha-2 country codes |
| `prize_description` | `string` | Optional `flags.4` | Can contain a textual description of additional giveaway prizes |
| `random_id` | `long` | Required | Random ID to avoid resending the giveaway. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `until_date` | `int` | Required | The end date of the giveaway, must be at most giveaway\_period\_max seconds in the future; see here for more info on giveaways |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `users` | `int` | Required | Number of winners |

## Type

[`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md)

Other constructors of this type : [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md)

## Related

[`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Added
