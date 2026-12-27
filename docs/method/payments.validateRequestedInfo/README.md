[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / validateRequestedInfo

# payments.validateRequestedInfo

Submit requested order information for validation

```tl
payments.validateRequestedInfo#b6c8f12b flags:# save:flags.0?true invoice:InputInvoice info:PaymentRequestedInfo = payments.ValidatedRequestedInfo;
```

* ID : `#b6c8f12b`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.validateRequestedInfo/](https://tl.liveproto.dev/method/payments.validateRequestedInfo/)
* Telegram docs : [core.telegram.org/method/payments.validateRequestedInfo](https://core.telegram.org/method/payments.validateRequestedInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `save` | `true` | Flag `flags.0` | Save order information to re-use it for future orders |
| `invoice` | [`InputInvoice`](../../type/InputInvoice/README.md) | Required | Invoice |
| `info` | [`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md) | Required | Requested order information |

## Result

[`payments.ValidatedRequestedInfo`](../../type/payments.ValidatedRequestedInfo/README.md)

Constructors that can be returned : [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.clearSavedInfo`](../../method/payments.clearSavedInfo/README.md) , [`payments.getGiveawayInfo`](../../method/payments.getGiveawayInfo/README.md) , [`payments.getSavedInfo`](../../method/payments.getSavedInfo/README.md) , [`payments.getUniqueStarGiftValueInfo`](../../method/payments.getUniqueStarGiftValueInfo/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
