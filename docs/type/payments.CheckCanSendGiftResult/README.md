[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / CheckCanSendGiftResult

# payments.CheckCanSendGiftResult

Specifies if a gift can or cannot be sent

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.CheckCanSendGiftResult/](https://tl.liveproto.dev/type/payments.CheckCanSendGiftResult/)
* Telegram docs : [core.telegram.org/type/payments.CheckCanSendGiftResult](https://core.telegram.org/type/payments.CheckCanSendGiftResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.checkCanSendGiftResultOk`](../../constructor/payments.checkCanSendGiftResultOk/README.md) | `#374fa7ad` | The specified gift can be sent |
| [`payments.checkCanSendGiftResultFail`](../../constructor/payments.checkCanSendGiftResultFail/README.md) | `#d5e58274` | The specified gift cannot be sent yet for the specified reason |

## Signature

```tl
payments.checkCanSendGiftResultOk#374fa7ad = payments.CheckCanSendGiftResult;
payments.checkCanSendGiftResultFail#d5e58274 reason:TextWithEntities = payments.CheckCanSendGiftResult;
```

## Used by

### Returned by 1

[`payments.checkCanSendGift`](../../method/payments.checkCanSendGift/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
