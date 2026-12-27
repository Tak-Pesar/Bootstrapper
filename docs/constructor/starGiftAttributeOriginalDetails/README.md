[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAttributeOriginalDetails

# starGiftAttributeOriginalDetails

Info about the sender, receiver and message attached to the original gift , before it was upgraded to a collectible gift

```tl
starGiftAttributeOriginalDetails#e0bff26c flags:# sender_id:flags.0?Peer recipient_id:Peer date:int message:flags.1?TextWithEntities = StarGiftAttribute;
```

* ID : `#e0bff26c`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAttributeOriginalDetails/](https://tl.liveproto.dev/constructor/starGiftAttributeOriginalDetails/)
* Telegram docs : [core.telegram.org/constructor/starGiftAttributeOriginalDetails](https://core.telegram.org/constructor/starGiftAttributeOriginalDetails)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `sender_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | Original sender of the gift, absent if the gift was private |
| `recipient_id` | [`Peer`](../../type/Peer/README.md) | Required | Original receiver of the gift |
| `date` | `int` | Required | When was the gift sent |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.1` | Original message attached to the gift, if present |

## Type

[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)

Other constructors of this type : [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeBackdrop`](../../constructor/starGiftAttributeBackdrop/README.md)

## Related

[`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`starGiftAttributeBackdrop`](../../constructor/starGiftAttributeBackdrop/README.md) , [`starGiftAttributeCounter`](../../constructor/starGiftAttributeCounter/README.md) , [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeRarity`](../../constructor/starGiftAttributeRarity/README.md) , [`starGiftAttributeIdBackdrop`](../../constructor/starGiftAttributeIdBackdrop/README.md) , [`starGiftAttributeIdModel`](../../constructor/starGiftAttributeIdModel/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
