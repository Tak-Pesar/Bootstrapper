[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / deleteStarGiftCollection

# payments.deleteStarGiftCollection

Delete a star gift collection

```tl
payments.deleteStarGiftCollection#ad5648e8 peer:InputPeer collection_id:int = Bool;
```

* ID : `#ad5648e8`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.deleteStarGiftCollection/](https://tl.liveproto.dev/method/payments.deleteStarGiftCollection/)
* Telegram docs : [core.telegram.org/method/payments.deleteStarGiftCollection](https://core.telegram.org/method/payments.deleteStarGiftCollection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer that owns the collection |
| `collection_id` | `int` | Required | ID of the collection |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.createStarGiftCollection`](../../method/payments.createStarGiftCollection/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.reorderStarGiftCollections`](../../method/payments.reorderStarGiftCollections/README.md) , [`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
