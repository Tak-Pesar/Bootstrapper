[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / communityForbidden

# communityForbidden

```tl
communityForbidden#fd3cdab8 flags:# id:long access_hash:flags.13?long title:string = Chat;
```

* ID : `#fd3cdab8`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/communityForbidden/](https://tl.liveproto.dev/constructor/communityForbidden/)
* Telegram docs : [core.telegram.org/constructor/communityForbidden](https://core.telegram.org/constructor/communityForbidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `id` | `long` | Required |  |
| `access_hash` | `long` | Optional `flags.13` |  |
| `title` | `string` | Required |  |

## Type

[`Chat`](../../type/Chat/README.md)

Other constructors of this type : [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`community`](../../constructor/community/README.md)

## Related

[`community`](../../constructor/community/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`notifyCommunity`](../../constructor/notifyCommunity/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
