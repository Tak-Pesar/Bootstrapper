[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / ValidatedRequestedInfo

# payments.ValidatedRequestedInfo

Validated requested info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.ValidatedRequestedInfo/](https://tl.liveproto.dev/type/payments.ValidatedRequestedInfo/)
* Telegram docs : [core.telegram.org/type/payments.ValidatedRequestedInfo](https://core.telegram.org/type/payments.ValidatedRequestedInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md) | `#d1451883` | Validated user-provided info |

## Signature

```tl
payments.validatedRequestedInfo#d1451883 flags:# id:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = payments.ValidatedRequestedInfo;
```

## Used by

### Returned by 1

[`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
