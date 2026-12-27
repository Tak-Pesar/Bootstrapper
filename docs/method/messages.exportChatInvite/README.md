[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / exportChatInvite

# messages.exportChatInvite

Export an invite link for a chat

```tl
messages.exportChatInvite#a455de90 flags:# legacy_revoke_permanent:flags.2?true request_needed:flags.3?true peer:InputPeer expire_date:flags.0?int usage_limit:flags.1?int title:flags.4?string subscription_pricing:flags.5?StarsSubscriptionPricing = ExportedChatInvite;
```

* ID : `#a455de90`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.exportChatInvite/](https://tl.liveproto.dev/method/messages.exportChatInvite/)
* Telegram docs : [core.telegram.org/method/messages.exportChatInvite](https://core.telegram.org/method/messages.exportChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `legacy_revoke_permanent` | `true` | Flag `flags.2` | Legacy flag, reproducing legacy behavior of this method: if set, revokes all previous links before creating a new one. Kept for bot API BC, should not be used by modern clients |
| `request_needed` | `true` | Flag `flags.3` | Whether admin confirmation is required before admitting each separate user into the chat |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat |
| `expire_date` | `int` | Optional `flags.0` | Expiration date |
| `usage_limit` | `int` | Optional `flags.1` | Maximum number of users that can join using this link |
| `title` | `string` | Optional `flags.4` | Description of the invite link, visible only to administrators |
| `subscription_pricing` | [`StarsSubscriptionPricing`](../../type/StarsSubscriptionPricing/README.md) | Optional `flags.5` | For Telegram Star subscriptions , contains the pricing of the subscription the user must activate to join the private channel |

## Result

[`ExportedChatInvite`](../../type/ExportedChatInvite/README.md)

Constructors that can be returned : [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `EXPIRE_DATE_INVALID` | The specified expiration date is invalid |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PRICING_CHAT_INVALID` | The pricing for the subscription is invalid, the maximum price is specified in the stars\_subscription\_amount\_max config key |
| 400 | `SUBSCRIPTION_PERIOD_INVALID` | The specified subscription\_pricing.period is invalid |
| 400 | `USAGE_LIMIT_INVALID` | The specified usage limit is invalid |

## Related

[`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Added
