[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getPaymentForm

# payments.getPaymentForm

Get a payment form

```tl
payments.getPaymentForm#37148dbb flags:# invoice:InputInvoice theme_params:flags.0?DataJSON = payments.PaymentForm;
```

* ID : `#37148dbb`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getPaymentForm/](https://tl.liveproto.dev/method/payments.getPaymentForm/)
* Telegram docs : [core.telegram.org/method/payments.getPaymentForm](https://core.telegram.org/method/payments.getPaymentForm)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `invoice` | [`InputInvoice`](../../type/InputInvoice/README.md) | Required | Invoice |
| `theme_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.0` | Theme parameters |

## Result

[`payments.PaymentForm`](../../type/payments.PaymentForm/README.md)

Constructors that can be returned : [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `API_GIFT_RESTRICTED_UPDATE_APP` | Please update the app to access the gift API |
| 400 | `BOOST_PEER_INVALID` | The specified boost\_peer is invalid |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `BOT_INVOICE_INVALID` | The specified invoice is invalid |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `GIFT_MONTHS_INVALID` | The value passed in invoice.inputInvoicePremiumGiftStars.months is invalid |
| 400 | `GIFT_STARS_INVALID` | The specified amount of stars is invalid |
| 400 | `INVOICE_INVALID` | The specified invoice is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MESSAGE_TOO_LONG` | The provided message is too long |
| 400 | `MONTH_INVALID` | The number of months specified in [inputInvoicePremiumGiftStars](../../constructor/inputInvoicePremiumGiftStars/README.md).months is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `NO_PAYMENT_NEEDED` | The upgrade/transfer of the specified gift was already paid for or is free |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PREMIUM_PURPOSE_INVALID` | The specified [InputStorePaymentPurpose](../../type/InputStorePaymentPurpose/README.md) is invalid |
| 400 | `SLUG_INVALID` | The specified invoice slug is invalid |
| 400 | `STARGIFT_ALREADY_CONVERTED` | The specified star gift was already converted to Stars |
| 400 | `STARGIFT_ALREADY_REFUNDED` | The specified star gift was already refunded |
| 400 | `STARGIFT_ALREADY_UPGRADED` | The specified gift was already upgraded to a collectible gift |
| 406 | `STARGIFT_EXPORT_IN_PROGRESS` | A gift export is in progress, a detailed and localized description for the error will be emitted via an [updateServiceNotification](../../constructor/updateServiceNotification/README.md) as specified here |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |
| 400 | `STARGIFT_MESSAGE_INVALID` | The specified [inputInvoiceStarGift](../../constructor/inputInvoiceStarGift/README.md).message is invalid |
| 400 | `STARGIFT_NOT_FOUND` | The specified gift was not found |
| 400 | `STARGIFT_NOT_OWNER` | You're not the owner of the gift you trying to transfer |
| 400 | `STARGIFT_NOT_UNIQUE` | You can't transfer a non-collectible gift |
| 400 | `STARGIFT_OWNER_INVALID` | You cannot transfer or sell a gift owned by another user |
| 400 | `STARGIFT_PEER_INVALID` | The specified [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).peer is invalid |
| 400 | `STARGIFT_RESELL_CURRENCY_NOT_ALLOWED` | You can't buy the gift using the specified currency (i.e. trying to pay in Stars for TON gifts) |
| 400 | `STARGIFT_RESELL_TOO_EARLY_%d` | You will be able to resell this gift in %d seconds |
| 400 | `STARGIFT_SLUG_INVALID` | The specified gift slug is invalid |
| 400 | `STARGIFT_TRANSFER_TOO_EARLY_%d` | You cannot transfer this gift yet, wait %d seconds |
| 400 | `STARGIFT_UPGRADE_UNAVAILABLE` | A received gift can only be upgraded to a collectible gift if the [messageActionStarGift](../../constructor/messageActionStarGift/README.md)/[savedStarGift](../../constructor/savedStarGift/README.md).can\_upgrade flag is set |
| 406 | `STARS_FORM_AMOUNT_MISMATCH` | The form amount has changed, please fetch the new form using payments.getPaymentForm and restart the process |
| 400 | `TO_ID_INVALID` | The specified to\_id of the passed [inputInvoiceStarGiftResale](../../constructor/inputInvoiceStarGiftResale/README.md) or [inputInvoiceStarGiftTransfer](../../constructor/inputInvoiceStarGiftTransfer/README.md) is invalid |
| 400 | `UNTIL_DATE_INVALID` | Invalid until date provided |
| 403 | `USER_DISALLOWED_STARGIFTS` | The recipient user has configured restrictions on which categories of star gifts they're willing to accept (unique, limited, or unlimited): the sender attempted to get a payment form for a gift that falls into a category the recipient has blocked |

## Related

[`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.getPaymentReceipt`](../../method/payments.getPaymentReceipt/README.md) , [`payments.sendStarsForm`](../../method/payments.sendStarsForm/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
