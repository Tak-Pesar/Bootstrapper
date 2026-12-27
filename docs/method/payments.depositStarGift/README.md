[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / depositStarGift

# payments.depositStarGift

```tl
payments.depositStarGift#c0a2ea9f flags:# hide_sender:flags.0?true peer:InputPeer slug:string = payments.StarGiftDepositPayload;
```

* ID : `#c0a2ea9f`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.depositStarGift/](https://tl.liveproto.dev/method/payments.depositStarGift/)
* Telegram docs : [core.telegram.org/method/payments.depositStarGift](https://core.telegram.org/method/payments.depositStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `hide_sender` | `true` | Flag `flags.0` |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `slug` | `string` | Required |  |

## Result

[`payments.StarGiftDepositPayload`](../../type/payments.StarGiftDepositPayload/README.md)

Constructors that can be returned : [`payments.starGiftDepositPayload`](../../constructor/payments.starGiftDepositPayload/README.md)

## Related

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
