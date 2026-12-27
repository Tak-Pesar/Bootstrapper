[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / checkCanSendGiftResultFail

# payments.checkCanSendGiftResultFail

The specified gift cannot be sent yet for the specified reason

```tl
payments.checkCanSendGiftResultFail#d5e58274 reason:TextWithEntities = payments.CheckCanSendGiftResult;
```

* ID : `#d5e58274`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.checkCanSendGiftResultFail/](https://tl.liveproto.dev/constructor/payments.checkCanSendGiftResultFail/)
* Telegram docs : [core.telegram.org/constructor/payments.checkCanSendGiftResultFail](https://core.telegram.org/constructor/payments.checkCanSendGiftResultFail)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `reason` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The reason why it can't be sent yet |

## Type

[`payments.CheckCanSendGiftResult`](../../type/payments.CheckCanSendGiftResult/README.md)

Other constructors of this type : [`payments.checkCanSendGiftResultOk`](../../constructor/payments.checkCanSendGiftResultOk/README.md)

## Related

[`payments.checkCanSendGiftResultOk`](../../constructor/payments.checkCanSendGiftResultOk/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.checkedGiftCode`](../../constructor/payments.checkedGiftCode/README.md) , [`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
