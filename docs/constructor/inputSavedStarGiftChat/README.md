[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputSavedStarGiftChat

# inputSavedStarGiftChat

A gift received by a channel we own

```tl
inputSavedStarGiftChat#f101aa7f peer:InputPeer saved_id:long = InputSavedStarGift;
```

* ID : `#f101aa7f`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputSavedStarGiftChat/](https://tl.liveproto.dev/constructor/inputSavedStarGiftChat/)
* Telegram docs : [core.telegram.org/constructor/inputSavedStarGiftChat](https://core.telegram.org/constructor/inputSavedStarGiftChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel |
| `saved_id` | `long` | Required | ID of the gift, must be the saved\_id of a [messageActionStarGift](../../constructor/messageActionStarGift/README.md)/[messageActionStarGiftUnique](../../constructor/messageActionStarGiftUnique/README.md) constructor |

## Type

[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)

Other constructors of this type : [`inputSavedStarGiftUser`](../../constructor/inputSavedStarGiftUser/README.md) , [`inputSavedStarGiftSlug`](../../constructor/inputSavedStarGiftSlug/README.md)

## Related

[`inputSavedStarGiftSlug`](../../constructor/inputSavedStarGiftSlug/README.md) , [`inputSavedStarGiftUser`](../../constructor/inputSavedStarGiftUser/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`inputChatThemeUniqueGift`](../../constructor/inputChatThemeUniqueGift/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
