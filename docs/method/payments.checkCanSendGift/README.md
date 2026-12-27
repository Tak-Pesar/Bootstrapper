[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / checkCanSendGift

# payments.checkCanSendGift

Check if the specified gift can be sent

```tl
payments.checkCanSendGift#c0c4edc9 gift_id:long = payments.CheckCanSendGiftResult;
```

* ID : `#c0c4edc9`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.checkCanSendGift/](https://tl.liveproto.dev/method/payments.checkCanSendGift/)
* Telegram docs : [core.telegram.org/method/payments.checkCanSendGift](https://core.telegram.org/method/payments.checkCanSendGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift_id` | `long` | Required | Gift ID |

## Result

[`payments.CheckCanSendGiftResult`](../../type/payments.CheckCanSendGiftResult/README.md)

Constructors that can be returned : [`payments.checkCanSendGiftResultOk`](../../constructor/payments.checkCanSendGiftResultOk/README.md) , [`payments.checkCanSendGiftResultFail`](../../constructor/payments.checkCanSendGiftResultFail/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |

## Related

[`payments.checkGiftCode`](../../method/payments.checkGiftCode/README.md) , [`payments.sendStarGiftOffer`](../../method/payments.sendStarGiftOffer/README.md) , [`payments.applyGiftCode`](../../method/payments.applyGiftCode/README.md) , [`payments.canPurchaseStore`](../../method/payments.canPurchaseStore/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
