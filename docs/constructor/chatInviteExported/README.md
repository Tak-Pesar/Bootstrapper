[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatInviteExported

# chatInviteExported

Exported chat invite

```tl
chatInviteExported#a22cbd96 flags:# revoked:flags.0?true permanent:flags.5?true request_needed:flags.6?true link:string admin_id:long date:int start_date:flags.4?int expire_date:flags.1?int usage_limit:flags.2?int usage:flags.3?int requested:flags.7?int subscription_expired:flags.10?int title:flags.8?string subscription_pricing:flags.9?StarsSubscriptionPricing = ExportedChatInvite;
```

* ID : `#a22cbd96`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatInviteExported/](https://tl.liveproto.dev/constructor/chatInviteExported/)
* Telegram docs : [core.telegram.org/constructor/chatInviteExported](https://core.telegram.org/constructor/chatInviteExported)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoked` | `true` | Flag `flags.0` | Whether this chat invite was revoked |
| `permanent` | `true` | Flag `flags.5` | Whether this chat invite has no expiration |
| `request_needed` | `true` | Flag `flags.6` | Whether users importing this invite link will have to be approved to join the channel or group |
| `link` | `string` | Required | Chat invitation link |
| `admin_id` | `long` | Required | ID of the admin that created this chat invite |
| `date` | `int` | Required | When was this chat invite created |
| `start_date` | `int` | Optional `flags.4` | When was this chat invite last modified |
| `expire_date` | `int` | Optional `flags.1` | When does this chat invite expire |
| `usage_limit` | `int` | Optional `flags.2` | Maximum number of users that can join using this link |
| `usage` | `int` | Optional `flags.3` | How many users joined using this link |
| `requested` | `int` | Optional `flags.7` | Number of users that have already used this link to join |
| `subscription_expired` | `int` | Optional `flags.10` | For Telegram Star subscriptions , contains the number of chat members which have already joined the chat using the link, but have already left due to expiration of their subscription |
| `title` | `string` | Optional `flags.8` | Custom description for the invite link, visible only to admins |
| `subscription_pricing` | [`StarsSubscriptionPricing`](../../type/StarsSubscriptionPricing/README.md) | Optional `flags.9` | For Telegram Star subscriptions , contains the pricing of the subscription the user must activate to join the private channel |

## Type

[`ExportedChatInvite`](../../type/ExportedChatInvite/README.md)

Other constructors of this type : [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md)

## Related

[`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) , [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md) , [`exportedChatlistInvite`](../../constructor/exportedChatlistInvite/README.md) , [`chatAdminWithInvites`](../../constructor/chatAdminWithInvites/README.md) , [`privacyKeyChatInvite`](../../constructor/privacyKeyChatInvite/README.md) , [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Added
