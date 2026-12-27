[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaPaidMedia

# inputMediaPaidMedia

Paid media, see here for more info

```tl
inputMediaPaidMedia#c4103386 flags:# stars_amount:long extended_media:Vector<InputMedia> payload:flags.0?string = InputMedia;
```

* ID : `#c4103386`
* Schema : API , Layer 233
* Added : [Layer 183](../../layer/183/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaPaidMedia/](https://tl.liveproto.dev/constructor/inputMediaPaidMedia/)
* Telegram docs : [core.telegram.org/constructor/inputMediaPaidMedia](https://core.telegram.org/constructor/inputMediaPaidMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `stars_amount` | `long` | Required | The price of the media in Telegram Stars |
| `extended_media` | `Vector<`[`InputMedia`](../../type/InputMedia/README.md)`>` | Required | Photos or videos |
| `payload` | `string` | Optional `flags.0` | Bots only, specifies a custom payload that will then be passed in [updateBotPurchasedPaidMedia](../../constructor/updateBotPurchasedPaidMedia/README.md) when a payment is made (this field will not be visible to the user) |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Added
