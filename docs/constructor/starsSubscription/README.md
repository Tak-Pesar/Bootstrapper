[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsSubscription

# starsSubscription

Represents a Telegram Star subscription

```tl
starsSubscription#2e6eab1a flags:# canceled:flags.0?true can_refulfill:flags.1?true missing_balance:flags.2?true bot_canceled:flags.7?true id:string peer:Peer until_date:int pricing:StarsSubscriptionPricing chat_invite_hash:flags.3?string title:flags.4?string photo:flags.5?WebDocument invoice_slug:flags.6?string = StarsSubscription;
```

* ID : `#2e6eab1a`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsSubscription/](https://tl.liveproto.dev/constructor/starsSubscription/)
* Telegram docs : [core.telegram.org/constructor/starsSubscription](https://core.telegram.org/constructor/starsSubscription)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `canceled` | `true` | Flag `flags.0` | Whether this subscription was cancelled |
| `can_refulfill` | `true` | Flag `flags.1` | Whether we left the associated private channel, but we can still rejoin it using [payments.fulfillStarsSubscription](../../method/payments.fulfillStarsSubscription/README.md) because the current subscription period hasn't expired yet |
| `missing_balance` | `true` | Flag `flags.2` | Whether this subscription has expired because there are not enough stars on the user's balance to extend it |
| `bot_canceled` | `true` | Flag `flags.7` | Set if this bot subscription was cancelled by the bot |
| `id` | `string` | Required | Subscription ID |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Identifier of the associated private chat |
| `until_date` | `int` | Required | Expiration date of the current subscription period |
| `pricing` | [`StarsSubscriptionPricing`](../../type/StarsSubscriptionPricing/README.md) | Required | Pricing of the subscription in Telegram Stars |
| `chat_invite_hash` | `string` | Optional `flags.3` | Invitation link, used to renew the subscription after cancellation or expiration |
| `title` | `string` | Optional `flags.4` | For bot subscriptions, the title of the subscription invoice |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.5` | For bot subscriptions, the photo from the subscription invoice |
| `invoice_slug` | `string` | Optional `flags.6` | For bot subscriptions, the identifier of the subscription invoice |

## Type

[`StarsSubscription`](../../type/StarsSubscription/README.md)

## Related

[`starsSubscriptionPricing`](../../constructor/starsSubscriptionPricing/README.md) , [`updateBotStarsSubscription`](../../constructor/updateBotStarsSubscription/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md) , [`starsRating`](../../constructor/starsRating/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Added
