[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getPremiumGiftCodeOptions

# payments.getPremiumGiftCodeOptions

Obtain a list of Telegram Premium giveaway/gift code options

```tl
payments.getPremiumGiftCodeOptions#2757ba54 flags:# boost_peer:flags.0?InputPeer = Vector<PremiumGiftCodeOption>;
```

* ID : `#2757ba54`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getPremiumGiftCodeOptions/](https://tl.liveproto.dev/method/payments.getPremiumGiftCodeOptions/)
* Telegram docs : [core.telegram.org/method/payments.getPremiumGiftCodeOptions](https://core.telegram.org/method/payments.getPremiumGiftCodeOptions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `boost_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | The channel that will start the giveaway |

## Result

`Vector<`[`PremiumGiftCodeOption`](../../type/PremiumGiftCodeOption/README.md)`>`

Constructors that can be returned : [`premiumGiftCodeOption`](../../constructor/premiumGiftCodeOption/README.md)

## Related

[`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md) , [`payments.applyGiftCode`](../../method/payments.applyGiftCode/README.md) , [`payments.checkGiftCode`](../../method/payments.checkGiftCode/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
