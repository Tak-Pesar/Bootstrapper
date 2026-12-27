[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStorePaymentPremiumSubscription

# inputStorePaymentPremiumSubscription

Info about a Telegram Premium purchase

```tl
inputStorePaymentPremiumSubscription#a6751e66 flags:# restore:flags.0?true upgrade:flags.1?true = InputStorePaymentPurpose;
```

* ID : `#a6751e66`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStorePaymentPremiumSubscription/](https://tl.liveproto.dev/constructor/inputStorePaymentPremiumSubscription/)
* Telegram docs : [core.telegram.org/constructor/inputStorePaymentPremiumSubscription](https://core.telegram.org/constructor/inputStorePaymentPremiumSubscription)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `restore` | `true` | Flag `flags.0` | Pass true if this is a restore of a Telegram Premium purchase; only for the App Store |
| `upgrade` | `true` | Flag `flags.1` | Pass true if this is an upgrade from a monthly subscription to a yearly subscription; only for App Store |

## Type

[`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md)

Other constructors of this type : [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md)

## Related

[`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 144](../../layer/144/README.md) : Added
