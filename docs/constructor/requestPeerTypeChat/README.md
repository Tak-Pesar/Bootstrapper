[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestPeerTypeChat

# requestPeerTypeChat

Choose a chat or supergroup

```tl
requestPeerTypeChat#c9f06e1b flags:# creator:flags.0?true bot_participant:flags.5?true has_username:flags.3?Bool forum:flags.4?Bool user_admin_rights:flags.1?ChatAdminRights bot_admin_rights:flags.2?ChatAdminRights = RequestPeerType;
```

* ID : `#c9f06e1b`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestPeerTypeChat/](https://tl.liveproto.dev/constructor/requestPeerTypeChat/)
* Telegram docs : [core.telegram.org/constructor/requestPeerTypeChat](https://core.telegram.org/constructor/requestPeerTypeChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether to allow only choosing chats or supergroups that were created by the current user |
| `bot_participant` | `true` | Flag `flags.5` | Whether to allow only choosing chats or supergroups where the bot is a participant |
| `has_username` | [`Bool`](../../type/Bool/README.md) | Optional `flags.3` | If specified, allows only choosing channels with or without a username, according to the value of Bool |
| `forum` | [`Bool`](../../type/Bool/README.md) | Optional `flags.4` | If specified, allows only choosing chats or supergroups that are or aren't forums, according to the value of Bool |
| `user_admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.1` | If specified, allows only choosing chats or supergroups where the current user is an admin with at least the specified admin rights |
| `bot_admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.2` | If specified, allows only choosing chats or supergroups where the bot is an admin with at least the specified admin rights |

## Type

[`RequestPeerType`](../../type/RequestPeerType/README.md)

Other constructors of this type : [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md)

## Related

[`attachMenuPeerTypeChat`](../../constructor/attachMenuPeerTypeChat/README.md) , [`inlineQueryPeerTypeChat`](../../constructor/inlineQueryPeerTypeChat/README.md) , [`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md) , [`peerChat`](../../constructor/peerChat/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
