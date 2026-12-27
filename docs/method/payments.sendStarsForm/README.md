[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / sendStarsForm

# payments.sendStarsForm

Make a payment using Telegram Stars, see here for more info

```tl
payments.sendStarsForm#7998c914 form_id:long invoice:InputInvoice = payments.PaymentResult;
```

* ID : `#7998c914`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.sendStarsForm/](https://tl.liveproto.dev/method/payments.sendStarsForm/)
* Telegram docs : [core.telegram.org/method/payments.sendStarsForm](https://core.telegram.org/method/payments.sendStarsForm)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `form_id` | `long` | Required | Payment form ID |
| `invoice` | [`InputInvoice`](../../type/InputInvoice/README.md) | Required | Invoice |

## Result

[`payments.PaymentResult`](../../type/payments.PaymentResult/README.md)

Constructors that can be returned : [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `API_GIFT_RESTRICTED_UPDATE_APP` | Please update the app to access the gift API |
| 400 | `BALANCE_TOO_LOW` | The transaction cannot be completed because the current Telegram Stars balance is too low |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `BOT_INVOICE_INVALID` | The specified invoice is invalid |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `FORM_EXPIRED` | The form was generated more than 10 minutes ago and has expired, please re-generate it using [payments.getPaymentForm](../../method/payments.getPaymentForm/README.md) and pass the new form\_id |
| 400 | `FORM_ID_EMPTY` | The specified form ID is empty |
| 400 | `FORM_SUBMIT_DUPLICATE` | The same payment form was already submitted. |
| 400 | `FORM_UNSUPPORTED` | Please update your client |
| 400 | `GIFT_STARS_INVALID` | The specified amount of stars is invalid |
| 400 | `MEDIA_ALREADY_PAID` | You already paid for the specified media |
| 400 | `MONTH_INVALID` | The number of months specified in [inputInvoicePremiumGiftStars](../../constructor/inputInvoicePremiumGiftStars/README.md).months is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 406 | `PRECHECKOUT_FAILED` | Precheckout failed, a detailed and localized description for the error will be emitted via an [updateServiceNotification](../../constructor/updateServiceNotification/README.md) as specified here |
| 400 | `PURPOSE_INVALID` | The specified payment purpose is invalid |
| 400 | `STARGIFT_ALREADY_UPGRADED` | The specified gift was already upgraded to a collectible gift |
| 400 | `STARGIFT_NOT_FOUND` | The specified gift was not found |
| 400 | `STARGIFT_OWNER_INVALID` | You cannot transfer or sell a gift owned by another user |
| 400 | `STARGIFT_SLUG_INVALID` | The specified gift slug is invalid |
| 400 | `STARGIFT_USAGE_LIMITED` | The gift is sold out |
| 400 | `STARGIFT_USER_USAGE_LIMITED` | You've reached the [starGift](../../constructor/starGift/README.md).limited\_per\_user limit, you can't buy any more gifts of this type |
| 406 | `STARS_FORM_AMOUNT_MISMATCH` | The form amount has changed, please fetch the new form using [payments.getPaymentForm](../../method/payments.getPaymentForm/README.md) and restart the process |
| 400 | `TO_ID_INVALID` | The specified to\_id of the passed [inputInvoiceStarGiftResale](../../constructor/inputInvoiceStarGiftResale/README.md) or [inputInvoiceStarGiftTransfer](../../constructor/inputInvoiceStarGiftTransfer/README.md) is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.sendStarGiftOffer`](../../method/payments.sendStarGiftOffer/README.md) , [`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Changed
* [Layer 181](../../layer/181/README.md) : Added
