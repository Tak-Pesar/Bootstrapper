[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatInviteImporter

# chatInviteImporter

When and which user joined the chat using a chat invite

```tl
chatInviteImporter#8c5adfd9 flags:# requested:flags.0?true via_chatlist:flags.3?true user_id:long date:int about:flags.2?string approved_by:flags.1?long = ChatInviteImporter;
```

* ID : `#8c5adfd9`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatInviteImporter/](https://tl.liveproto.dev/constructor/chatInviteImporter/)
* Telegram docs : [core.telegram.org/constructor/chatInviteImporter](https://core.telegram.org/constructor/chatInviteImporter)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `requested` | `true` | Flag `flags.0` | Whether this user currently has a pending join request |
| `via_chatlist` | `true` | Flag `flags.3` | The participant joined by importing a chat folder deep link |
| `user_id` | `long` | Required | The user |
| `date` | `int` | Required | When did the user join |
| `about` | `string` | Optional `flags.2` | For users with pending requests, contains bio of the user that requested to join |
| `approved_by` | `long` | Optional `flags.1` | The administrator that approved the join request of the user |

## Type

[`ChatInviteImporter`](../../type/ChatInviteImporter/README.md)

## Related

[`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md) , [`chatAdminWithInvites`](../../constructor/chatAdminWithInvites/README.md) , [`privacyKeyChatInvite`](../../constructor/privacyKeyChatInvite/README.md) , [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Added
