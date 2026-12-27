[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / withdrawStarGift

# payments.withdrawStarGift

```tl
payments.withdrawStarGift#ec2030ae flags:# keep_on_profile:flags.0?true stargift:InputSavedStarGift tmp_password:bytes = Bool;
```

* ID : `#ec2030ae`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.withdrawStarGift/](https://tl.liveproto.dev/method/payments.withdrawStarGift/)
* Telegram docs : [core.telegram.org/method/payments.withdrawStarGift](https://core.telegram.org/method/payments.withdrawStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `keep_on_profile` | `true` | Flag `flags.0` |  |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required |  |
| `tmp_password` | `bytes` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
