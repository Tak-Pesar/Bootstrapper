[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / SavedInfo

# payments.SavedInfo

Saved payment info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.SavedInfo/](https://tl.liveproto.dev/type/payments.SavedInfo/)
* Telegram docs : [core.telegram.org/type/payments.SavedInfo](https://core.telegram.org/type/payments.SavedInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) | `#fb8fe43c` | Saved server-side order information |

## Signature

```tl
payments.savedInfo#fb8fe43c flags:# has_saved_credentials:flags.1?true saved_info:flags.0?PaymentRequestedInfo = payments.SavedInfo;
```

## Used by

### Returned by 1

[`payments.getSavedInfo`](../../method/payments.getSavedInfo/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
