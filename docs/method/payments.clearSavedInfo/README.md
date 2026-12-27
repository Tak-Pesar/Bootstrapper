[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / clearSavedInfo

# payments.clearSavedInfo

Clear saved payment information

```tl
payments.clearSavedInfo#d83d70c1 flags:# credentials:flags.0?true info:flags.1?true = Bool;
```

* ID : `#d83d70c1`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.clearSavedInfo/](https://tl.liveproto.dev/method/payments.clearSavedInfo/)
* Telegram docs : [core.telegram.org/method/payments.clearSavedInfo](https://core.telegram.org/method/payments.clearSavedInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `credentials` | `true` | Flag `flags.0` | Remove saved payment credentials |
| `info` | `true` | Flag `flags.1` | Clear the last order settings saved by the user |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`payments.getSavedInfo`](../../method/payments.getSavedInfo/README.md) , [`payments.getGiveawayInfo`](../../method/payments.getGiveawayInfo/README.md) , [`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getUniqueStarGiftValueInfo`](../../method/payments.getUniqueStarGiftValueInfo/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
