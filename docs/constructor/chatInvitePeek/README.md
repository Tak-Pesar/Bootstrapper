[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatInvitePeek

# chatInvitePeek

A chat invitation that also allows peeking into the group to read messages without joining it

```tl
chatInvitePeek#61695cb0 chat:Chat expires:int = ChatInvite;
```

* ID : `#61695cb0`
* Schema : API , Layer 233
* Added : [Layer 115](../../layer/115/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatInvitePeek/](https://tl.liveproto.dev/constructor/chatInvitePeek/)
* Telegram docs : [core.telegram.org/constructor/chatInvitePeek](https://core.telegram.org/constructor/chatInvitePeek)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat` | [`Chat`](../../type/Chat/README.md) | Required | Chat information |
| `expires` | `int` | Required | Read-only anonymous access to this group will be revoked at this date |

## Type

[`ChatInvite`](../../type/ChatInvite/README.md)

Other constructors of this type : [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md)

## Related

[`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) , [`chatAdminWithInvites`](../../constructor/chatAdminWithInvites/README.md) , [`privacyKeyChatInvite`](../../constructor/privacyKeyChatInvite/README.md) , [`chatInvitePublicJoinRequests`](../../constructor/chatInvitePublicJoinRequests/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md)

## Layer history

* [Layer 115](../../layer/115/README.md) : Added
