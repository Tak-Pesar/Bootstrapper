[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / reorderStarGiftCollections

# payments.reorderStarGiftCollections

Reorder the star gift collections on an owned peer's profile

```tl
payments.reorderStarGiftCollections#c32af4cc peer:InputPeer order:Vector<int> = Bool;
```

* ID : `#c32af4cc`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.reorderStarGiftCollections/](https://tl.liveproto.dev/method/payments.reorderStarGiftCollections/)
* Telegram docs : [core.telegram.org/method/payments.reorderStarGiftCollections](https://core.telegram.org/method/payments.reorderStarGiftCollections)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The owned peer |
| `order` | `Vector<int>` | Required | New collection order |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.createStarGiftCollection`](../../method/payments.createStarGiftCollection/README.md) , [`payments.deleteStarGiftCollection`](../../method/payments.deleteStarGiftCollection/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
