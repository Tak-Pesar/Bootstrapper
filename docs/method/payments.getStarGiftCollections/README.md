[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftCollections

# payments.getStarGiftCollections

Fetches all star gift collections of a peer

```tl
payments.getStarGiftCollections#981b91dd peer:InputPeer hash:long = payments.StarGiftCollections;
```

* ID : `#981b91dd`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftCollections/](https://tl.liveproto.dev/method/payments.getStarGiftCollections/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftCollections](https://core.telegram.org/method/payments.getStarGiftCollections)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer |
| `hash` | `long` | Required | Hash (generated as specified here ) using the [starGiftCollection](../../constructor/starGiftCollection/README.md).hash field (not the collection\_id field) of all collections returned by a previous method call, to avoid refetching the result if it hasn't changed |

## Result

[`payments.StarGiftCollections`](../../type/payments.StarGiftCollections/README.md)

Constructors that can be returned : [`payments.starGiftCollectionsNotModified`](../../constructor/payments.starGiftCollectionsNotModified/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.createStarGiftCollection`](../../method/payments.createStarGiftCollection/README.md) , [`payments.deleteStarGiftCollection`](../../method/payments.deleteStarGiftCollection/README.md) , [`payments.reorderStarGiftCollections`](../../method/payments.reorderStarGiftCollections/README.md) , [`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
