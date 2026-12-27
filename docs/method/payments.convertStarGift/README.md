[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / convertStarGift

# payments.convertStarGift

Convert a received gift into Telegram Stars: this will permanently destroy the gift, converting it into [starGift](../../constructor/starGift/README.md).convert\_stars Telegram Stars, added to the user's balance

```tl
payments.convertStarGift#74bf076b stargift:InputSavedStarGift = Bool;
```

* ID : `#74bf076b`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.convertStarGift/](https://tl.liveproto.dev/method/payments.convertStarGift/)
* Telegram docs : [core.telegram.org/method/payments.convertStarGift](https://core.telegram.org/method/payments.convertStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The gift to convert |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |
| 400 | `STARGIFT_PEER_INVALID` | The specified [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).peer is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Added
