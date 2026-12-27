[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftCollection

# starGiftCollection

Represents a star gift collection

```tl
starGiftCollection#9d6b13b0 flags:# collection_id:int title:string icon:flags.0?Document gifts_count:int hash:long = StarGiftCollection;
```

* ID : `#9d6b13b0`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftCollection/](https://tl.liveproto.dev/constructor/starGiftCollection/)
* Telegram docs : [core.telegram.org/constructor/starGiftCollection](https://core.telegram.org/constructor/starGiftCollection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `collection_id` | `int` | Required | The ID of the collection |
| `title` | `string` | Required | Title of the collection |
| `icon` | [`Document`](../../type/Document/README.md) | Optional `flags.0` | Optional icon for the collection, taken from the first gift in the collection |
| `gifts_count` | `int` | Required | Number of gifts in the collection |
| `hash` | `long` | Required | Field to use instead of collection\_id when generating the hash to pass to [payments.getStarGiftCollections](../../method/payments.getStarGiftCollections/README.md) |

## Type

[`StarGiftCollection`](../../type/StarGiftCollection/README.md)

## Related

[`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md) , [`starGiftBackground`](../../constructor/starGiftBackground/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
