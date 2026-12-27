[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / canPurchaseStore

# payments.canPurchaseStore

Checks whether a purchase is possible. Must be called before in-store purchase, official apps only

```tl
payments.canPurchaseStore#4fdc5ea7 purpose:InputStorePaymentPurpose = Bool;
```

* ID : `#4fdc5ea7`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.canPurchaseStore/](https://tl.liveproto.dev/method/payments.canPurchaseStore/)
* Telegram docs : [core.telegram.org/method/payments.canPurchaseStore](https://core.telegram.org/method/payments.canPurchaseStore)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `purpose` | [`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) | Required | Payment purpose |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_PURPOSE_INVALID` | The specified payment purpose is invalid |
| 406 | `PREMIUM_CURRENTLY_UNAVAILABLE` | You cannot currently purchase a Premium subscription |

## Related

[`payments.assignAppStoreTransaction`](../../method/payments.assignAppStoreTransaction/README.md) , [`payments.checkCanSendGift`](../../method/payments.checkCanSendGift/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
