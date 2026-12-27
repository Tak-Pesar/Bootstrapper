[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / savedInfo

# payments.savedInfo

Saved server-side order information

```tl
payments.savedInfo#fb8fe43c flags:# has_saved_credentials:flags.1?true saved_info:flags.0?PaymentRequestedInfo = payments.SavedInfo;
```

* ID : `#fb8fe43c`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.savedInfo/](https://tl.liveproto.dev/constructor/payments.savedInfo/)
* Telegram docs : [core.telegram.org/constructor/payments.savedInfo](https://core.telegram.org/constructor/payments.savedInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_saved_credentials` | `true` | Flag `flags.1` | Whether the user has some saved payment credentials |
| `saved_info` | [`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md) | Optional `flags.0` | Saved server-side order information |

## Type

[`payments.SavedInfo`](../../type/payments.SavedInfo/README.md)

## Related

[`payments.giveawayInfo`](../../constructor/payments.giveawayInfo/README.md) , [`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md) , [`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
