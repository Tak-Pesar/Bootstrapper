[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / assignAppStoreTransaction

# payments.assignAppStoreTransaction

Informs server about a purchase made through the App Store: for official applications only

```tl
payments.assignAppStoreTransaction#80ed747d receipt:bytes purpose:InputStorePaymentPurpose = Updates;
```

* ID : `#80ed747d`
* Schema : API , Layer 233
* Added : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.assignAppStoreTransaction/](https://tl.liveproto.dev/method/payments.assignAppStoreTransaction/)
* Telegram docs : [core.telegram.org/method/payments.assignAppStoreTransaction](https://core.telegram.org/method/payments.assignAppStoreTransaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `receipt` | `bytes` | Required | Receipt |
| `purpose` | [`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) | Required | Payment purpose |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_PURPOSE_INVALID` | The specified payment purpose is invalid |
| 400 | `RECEIPT_EMPTY` | The specified receipt is empty |

## Related

[`payments.assignPlayMarketTransaction`](../../method/payments.assignPlayMarketTransaction/README.md) , [`payments.canPurchaseStore`](../../method/payments.canPurchaseStore/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getStarsTransactionsByID`](../../method/payments.getStarsTransactionsByID/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Added
