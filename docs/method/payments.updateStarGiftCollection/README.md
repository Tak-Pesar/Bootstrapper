[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / updateStarGiftCollection

# payments.updateStarGiftCollection

Add or remove gifts from a star gift collection , or rename the collection

```tl
payments.updateStarGiftCollection#4fddbee7 flags:# peer:InputPeer collection_id:int title:flags.0?string delete_stargift:flags.1?Vector<InputSavedStarGift> add_stargift:flags.2?Vector<InputSavedStarGift> order:flags.3?Vector<InputSavedStarGift> = StarGiftCollection;
```

* ID : `#4fddbee7`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.updateStarGiftCollection/](https://tl.liveproto.dev/method/payments.updateStarGiftCollection/)
* Telegram docs : [core.telegram.org/method/payments.updateStarGiftCollection](https://core.telegram.org/method/payments.updateStarGiftCollection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer that owns the collection |
| `collection_id` | `int` | Required | Collection ID |
| `title` | `string` | Optional `flags.0` | Title of the collection, to rename the collection |
| `delete_stargift` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Optional `flags.1` | Can contain a list of gifts to remove from the collection |
| `add_stargift` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Optional `flags.2` | Can contain a list of gifts to add to the collection |
| `order` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Optional `flags.3` | Can contain the new gift order |

## Result

[`StarGiftCollection`](../../type/StarGiftCollection/README.md)

Constructors that can be returned : [`starGiftCollection`](../../constructor/starGiftCollection/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.createStarGiftCollection`](../../method/payments.createStarGiftCollection/README.md) , [`payments.deleteStarGiftCollection`](../../method/payments.deleteStarGiftCollection/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.reorderStarGiftCollections`](../../method/payments.reorderStarGiftCollections/README.md) , [`payments.updateStarGiftPrice`](../../method/payments.updateStarGiftPrice/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
