[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / displayStarGift

# payments.displayStarGift

```tl
payments.displayStarGift#4aa5f0fe flags:# peer:flags.0?InputPeer slug:string = Bool;
```

* ID : `#4aa5f0fe`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.displayStarGift/](https://tl.liveproto.dev/method/payments.displayStarGift/)
* Telegram docs : [core.telegram.org/method/payments.displayStarGift](https://core.telegram.org/method/payments.displayStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` |  |
| `slug` | `string` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
