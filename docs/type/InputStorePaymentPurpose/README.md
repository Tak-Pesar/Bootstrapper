[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputStorePaymentPurpose

# InputStorePaymentPurpose

Info about a Telegram Premium purchase

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputStorePaymentPurpose/](https://tl.liveproto.dev/type/InputStorePaymentPurpose/)
* Telegram docs : [core.telegram.org/type/InputStorePaymentPurpose](https://core.telegram.org/type/InputStorePaymentPurpose)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) | `#a6751e66` | Info about a Telegram Premium purchase |
| [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) | `#616f7fe8` | Info about a gifted Telegram Premium purchase |
| [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) | `#fb790393` | Used to gift Telegram Premium subscriptions only to some specific subscribers of a channel/supergroup or to some of our contacts, see here for more i… |
| [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) | `#160544ca` | Used to pay for a giveaway, see here for more info |
| [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) | `#f9a2a6cb` | Used to top up the Telegram Stars balance of the current account |
| [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) | `#1d741ef7` | Used to gift Telegram Stars to a friend |
| [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) | `#751f08fa` | Used to pay for a star giveaway, see here for more info |
| [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md) | `#3fc18057` | Indicates payment for a login code |

## Signature

```tl
inputStorePaymentPremiumSubscription#a6751e66 flags:# restore:flags.0?true upgrade:flags.1?true = InputStorePaymentPurpose;
inputStorePaymentGiftPremium#616f7fe8 user_id:InputUser currency:string amount:long = InputStorePaymentPurpose;
inputStorePaymentPremiumGiftCode#fb790393 flags:# users:Vector<InputUser> boost_peer:flags.0?InputPeer currency:string amount:long message:flags.1?TextWithEntities = InputStorePaymentPurpose;
inputStorePaymentPremiumGiveaway#160544ca flags:# only_new_subscribers:flags.0?true winners_are_visible:flags.3?true boost_peer:InputPeer additional_peers:flags.1?Vector<InputPeer> countries_iso2:flags.2?Vector<string> prize_description:flags.4?string random_id:long until_date:int currency:string amount:long = InputStorePaymentPurpose;
inputStorePaymentStarsTopup#f9a2a6cb flags:# stars:long currency:string amount:long spend_purpose_peer:flags.0?InputPeer = InputStorePaymentPurpose;
inputStorePaymentStarsGift#1d741ef7 user_id:InputUser stars:long currency:string amount:long = InputStorePaymentPurpose;
inputStorePaymentStarsGiveaway#751f08fa flags:# only_new_subscribers:flags.0?true winners_are_visible:flags.3?true stars:long boost_peer:InputPeer additional_peers:flags.1?Vector<InputPeer> countries_iso2:flags.2?Vector<string> prize_description:flags.4?string random_id:long until_date:int currency:string amount:long users:int = InputStorePaymentPurpose;
inputStorePaymentAuthCode#3fc18057 flags:# restore:flags.0?true phone_number:string phone_code_hash:string premium_days:int currency:string amount:long = InputStorePaymentPurpose;
```

## Used by

### Accepted by 4

[`payments.assignAppStoreTransaction`](../../method/payments.assignAppStoreTransaction/README.md) , [`payments.assignPlayMarketTransaction`](../../method/payments.assignPlayMarketTransaction/README.md) , [`payments.canPurchaseStore`](../../method/payments.canPurchaseStore/README.md) , [`payments.launchPrepaidGiveaway`](../../method/payments.launchPrepaidGiveaway/README.md)

### Contained in 3

[`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
