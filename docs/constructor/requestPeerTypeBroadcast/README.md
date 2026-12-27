[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestPeerTypeBroadcast

# requestPeerTypeBroadcast

Choose a channel

```tl
requestPeerTypeBroadcast#339bef6c flags:# creator:flags.0?true has_username:flags.3?Bool user_admin_rights:flags.1?ChatAdminRights bot_admin_rights:flags.2?ChatAdminRights = RequestPeerType;
```

* ID : `#339bef6c`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestPeerTypeBroadcast/](https://tl.liveproto.dev/constructor/requestPeerTypeBroadcast/)
* Telegram docs : [core.telegram.org/constructor/requestPeerTypeBroadcast](https://core.telegram.org/constructor/requestPeerTypeBroadcast)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether to allow only choosing channels that were created by the current user |
| `has_username` | [`Bool`](../../type/Bool/README.md) | Optional `flags.3` | If specified, allows only choosing channels with or without a username, according to the value of Bool |
| `user_admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.1` | If specified, allows only choosing channels where the current user is an admin with at least the specified admin rights |
| `bot_admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.2` | If specified, allows only choosing channels where the bot is an admin with at least the specified admin rights |

## Type

[`RequestPeerType`](../../type/RequestPeerType/README.md)

Other constructors of this type : [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md)

## Related

[`attachMenuPeerTypeBroadcast`](../../constructor/attachMenuPeerTypeBroadcast/README.md) , [`inlineQueryPeerTypeBroadcast`](../../constructor/inlineQueryPeerTypeBroadcast/README.md) , [`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md) , [`attachMenuPeerTypeChat`](../../constructor/attachMenuPeerTypeChat/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
