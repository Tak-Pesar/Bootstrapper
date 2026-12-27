[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / createStarGiftCollection

# payments.createStarGiftCollection

Create a star gift collection

```tl
payments.createStarGiftCollection#1f4a0e87 peer:InputPeer title:string stargift:Vector<InputSavedStarGift> = StarGiftCollection;
```

* ID : `#1f4a0e87`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.createStarGiftCollection/](https://tl.liveproto.dev/method/payments.createStarGiftCollection/)
* Telegram docs : [core.telegram.org/method/payments.createStarGiftCollection](https://core.telegram.org/method/payments.createStarGiftCollection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to create the collection |
| `title` | `string` | Required | Title of the collection |
| `stargift` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Required | Gifts added to the collection |

## Result

[`StarGiftCollection`](../../type/StarGiftCollection/README.md)

Constructors that can be returned : [`starGiftCollection`](../../constructor/starGiftCollection/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.deleteStarGiftCollection`](../../method/payments.deleteStarGiftCollection/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.reorderStarGiftCollections`](../../method/payments.reorderStarGiftCollections/README.md) , [`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
