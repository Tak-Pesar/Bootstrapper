[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / saveStarGift

# payments.saveStarGift

Display or remove a received or hosted gift from our profile

```tl
payments.saveStarGift#2a2a697c flags:# unsave:flags.0?true stargift:InputSavedStarGift = Bool;
```

* ID : `#2a2a697c`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.saveStarGift/](https://tl.liveproto.dev/method/payments.saveStarGift/)
* Telegram docs : [core.telegram.org/method/payments.saveStarGift](https://core.telegram.org/method/payments.saveStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `unsave` | `true` | Flag `flags.0` | If set, hides the gift from our profile |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The gift to display or remove. A hosted collectible gift may be used by its host or owner |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |
| 400 | `STARGIFT_OBJECT_INVALID` | The specified star gift object is invalid |
| 400 | `STARGIFT_OWNER_INVALID` | You cannot transfer or sell a gift owned by another user |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Added
