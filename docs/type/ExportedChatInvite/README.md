[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ExportedChatInvite

# ExportedChatInvite

Exported chat invite

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ExportedChatInvite/](https://tl.liveproto.dev/type/ExportedChatInvite/)
* Telegram docs : [core.telegram.org/type/ExportedChatInvite](https://core.telegram.org/type/ExportedChatInvite)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatInviteExported`](../../constructor/chatInviteExported/README.md) | `#a22cbd96` | Exported chat invite |
| [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md) | `#ed107ab7` | Used in updates and in the channel log to indicate when a user is requesting to join or has joined a discussion group |

## Signature

```tl
chatInviteExported#a22cbd96 flags:# revoked:flags.0?true permanent:flags.5?true request_needed:flags.6?true link:string admin_id:long date:int start_date:flags.4?int expire_date:flags.1?int usage_limit:flags.2?int usage:flags.3?int requested:flags.7?int subscription_expired:flags.10?int title:flags.8?string subscription_pricing:flags.9?StarsSubscriptionPricing = ExportedChatInvite;
chatInvitePublicJoinRequests#ed107ab7 = ExportedChatInvite;
```

## Used by

### Returned by 1

[`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md)

### Contained in 13

[`channelAdminLogEventActionExportedInviteDelete`](../../constructor/channelAdminLogEventActionExportedInviteDelete/README.md) , [`channelAdminLogEventActionExportedInviteEdit`](../../constructor/channelAdminLogEventActionExportedInviteEdit/README.md) , [`channelAdminLogEventActionExportedInviteRevoke`](../../constructor/channelAdminLogEventActionExportedInviteRevoke/README.md) , [`channelAdminLogEventActionParticipantJoinByInvite`](../../constructor/channelAdminLogEventActionParticipantJoinByInvite/README.md) , [`channelAdminLogEventActionParticipantJoinByRequest`](../../constructor/channelAdminLogEventActionParticipantJoinByRequest/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`updateBotChatInviteRequester`](../../constructor/updateBotChatInviteRequester/README.md) , [`updateChannelParticipant`](../../constructor/updateChannelParticipant/README.md) , [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Added
