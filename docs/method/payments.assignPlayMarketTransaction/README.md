[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / assignPlayMarketTransaction

# payments.assignPlayMarketTransaction

Informs server about a purchase made through the Play Store: for official applications only

```tl
payments.assignPlayMarketTransaction#dffd50d3 receipt:DataJSON purpose:InputStorePaymentPurpose = Updates;
```

* ID : `#dffd50d3`
* Schema : API , Layer 233
* Added : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.assignPlayMarketTransaction/](https://tl.liveproto.dev/method/payments.assignPlayMarketTransaction/)
* Telegram docs : [core.telegram.org/method/payments.assignPlayMarketTransaction](https://core.telegram.org/method/payments.assignPlayMarketTransaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `receipt` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Receipt |
| `purpose` | [`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) | Required | Payment purpose |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DATA_JSON_INVALID` | The provided JSON data is invalid |

## Related

[`payments.assignAppStoreTransaction`](../../method/payments.assignAppStoreTransaction/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getStarsTransactionsByID`](../../method/payments.getStarsTransactionsByID/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Added
