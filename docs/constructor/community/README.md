[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / community

# community

```tl
community#65efe954 flags:# creator:flags.0?true left:flags.2?true min:flags.12?true flags2:# collapsed_in_dialogs:flags2.20?true id:long access_hash:flags.13?long title:string photo:ChatPhoto date:int admin_rights:flags.14?ChatAdminRights default_banned_rights:flags.18?ChatBannedRights = Chat;
```

* ID : `#65efe954`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/community/](https://tl.liveproto.dev/constructor/community/)
* Telegram docs : [core.telegram.org/constructor/community](https://core.telegram.org/constructor/community)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `creator` | `true` | Flag `flags.0` |  |
| `left` | `true` | Flag `flags.2` |  |
| `min` | `true` | Flag `flags.12` |  |
| `flags2` | `#` | Bit field |  |
| `collapsed_in_dialogs` | `true` | Flag `flags2.20` |  |
| `id` | `long` | Required |  |
| `access_hash` | `long` | Optional `flags.13` |  |
| `title` | `string` | Required |  |
| `photo` | [`ChatPhoto`](../../type/ChatPhoto/README.md) | Required |  |
| `date` | `int` | Required |  |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.14` |  |
| `default_banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Optional `flags.18` |  |

## Type

[`Chat`](../../type/Chat/README.md)

Other constructors of this type : [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md)

## Related

[`communityForbidden`](../../constructor/communityForbidden/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`notifyCommunity`](../../constructor/notifyCommunity/README.md) , [`communityPeerRequest`](../../constructor/communityPeerRequest/README.md) , [`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md) , [`inputNotifyCommunity`](../../constructor/inputNotifyCommunity/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
