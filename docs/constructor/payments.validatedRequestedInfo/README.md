[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / validatedRequestedInfo

# payments.validatedRequestedInfo

Validated user-provided info

```tl
payments.validatedRequestedInfo#d1451883 flags:# id:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = payments.ValidatedRequestedInfo;
```

* ID : `#d1451883`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.validatedRequestedInfo/](https://tl.liveproto.dev/constructor/payments.validatedRequestedInfo/)
* Telegram docs : [core.telegram.org/constructor/payments.validatedRequestedInfo](https://core.telegram.org/constructor/payments.validatedRequestedInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `string` | Optional `flags.0` | ID |
| `shipping_options` | `Vector<`[`ShippingOption`](../../type/ShippingOption/README.md)`>` | Optional `flags.1` | Shipping options |

## Type

[`payments.ValidatedRequestedInfo`](../../type/payments.ValidatedRequestedInfo/README.md)

## Related

[`payments.giveawayInfo`](../../constructor/payments.giveawayInfo/README.md) , [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) , [`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md) , [`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
