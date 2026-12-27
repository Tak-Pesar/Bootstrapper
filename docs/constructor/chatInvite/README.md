[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatInvite

# chatInvite

Chat invite info

```tl
chatInvite#5c9d3702 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true request_needed:flags.6?true verified:flags.7?true scam:flags.8?true fake:flags.9?true can_refulfill_subscription:flags.11?true title:string about:flags.5?string photo:Photo participants_count:int participants:flags.4?Vector<User> color:int subscription_pricing:flags.10?StarsSubscriptionPricing subscription_form_id:flags.12?long bot_verification:flags.13?BotVerification = ChatInvite;
```

* ID : `#5c9d3702`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatInvite/](https://tl.liveproto.dev/constructor/chatInvite/)
* Telegram docs : [core.telegram.org/constructor/chatInvite](https://core.telegram.org/constructor/chatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `channel` | `true` | Flag `flags.0` | Whether this is a channel/supergroup or a normal group |
| `broadcast` | `true` | Flag `flags.1` | Whether this is a channel |
| `public` | `true` | Flag `flags.2` | Whether this is a public channel/supergroup |
| `megagroup` | `true` | Flag `flags.3` | Whether this is a supergroup |
| `request_needed` | `true` | Flag `flags.6` | Whether the join request must be first approved by an administrator |
| `verified` | `true` | Flag `flags.7` | Is this chat or channel verified by Telegram? |
| `scam` | `true` | Flag `flags.8` | This chat is probably a scam |
| `fake` | `true` | Flag `flags.9` | If set, this chat was reported by many users as a fake or scam: be careful when interacting with it |
| `can_refulfill_subscription` | `true` | Flag `flags.11` | If set, indicates that the user has already paid for the associated Telegram Star subscriptions and it hasn't expired yet, so they may re-join the channel using [messages.importChatInvite](../../method/messages.importChatInvite/README.md) without repeating the payment |
| `title` | `string` | Required | Chat/supergroup/channel title |
| `about` | `string` | Optional `flags.5` | Description of the group of channel |
| `photo` | [`Photo`](../../type/Photo/README.md) | Required | Chat/supergroup/channel photo |
| `participants_count` | `int` | Required | Participant count |
| `participants` | `Vector<`[`User`](../../type/User/README.md)`>` | Optional `flags.4` | A few of the participants that are in the group |
| `color` | `int` | Required | Profile color palette ID |
| `subscription_pricing` | [`StarsSubscriptionPricing`](../../type/StarsSubscriptionPricing/README.md) | Optional `flags.10` | For Telegram Star subscriptions , contains the pricing of the subscription the user must activate to join the private channel |
| `subscription_form_id` | `long` | Optional `flags.12` | For Telegram Star subscriptions , the ID of the payment form for the subscription |
| `bot_verification` | [`BotVerification`](../../type/BotVerification/README.md) | Optional `flags.13` | Describes a bot verification icon |

## Type

[`ChatInvite`](../../type/ChatInvite/README.md)

Other constructors of this type : [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md)

## Related

[`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) , [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md) , [`chatAdminWithInvites`](../../constructor/chatAdminWithInvites/README.md) , [`privacyKeyChatInvite`](../../constructor/privacyKeyChatInvite/README.md) , [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 162](../../layer/162/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Added
