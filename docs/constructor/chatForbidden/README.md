[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatForbidden

# chatForbidden

A group to which the user has no access. E.g., because the user was kicked from the group

```tl
chatForbidden#6592a1a7 id:long title:string = Chat;
```

* ID : `#6592a1a7`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatForbidden/](https://tl.liveproto.dev/constructor/chatForbidden/)
* Telegram docs : [core.telegram.org/constructor/chatForbidden](https://core.telegram.org/constructor/chatForbidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | User identifier |
| `title` | `string` | Required | Group name |

## Type

[`Chat`](../../type/Chat/README.md)

Other constructors of this type : [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chat`](../../constructor/chat/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`community`](../../constructor/community/README.md)

## Related

[`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`chat`](../../constructor/chat/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatOnlines`](../../constructor/chatOnlines/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
