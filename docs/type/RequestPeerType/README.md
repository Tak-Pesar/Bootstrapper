[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / RequestPeerType

# RequestPeerType

Filtering criteria to use for the peer selection list shown to the user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/RequestPeerType/](https://tl.liveproto.dev/type/RequestPeerType/)
* Telegram docs : [core.telegram.org/type/RequestPeerType](https://core.telegram.org/type/RequestPeerType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) | `#5f3b8a00` | Choose a user |
| [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) | `#c9f06e1b` | Choose a chat or supergroup |
| [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) | `#339bef6c` | Choose a channel |
| [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md) | `#3e81e078` | Used in a keyboardButtonRequestPeer by a manager bot to ask a user to create a new managed bot , see here for more info |

## Signature

```tl
requestPeerTypeUser#5f3b8a00 flags:# bot:flags.0?Bool premium:flags.1?Bool = RequestPeerType;
requestPeerTypeChat#c9f06e1b flags:# creator:flags.0?true bot_participant:flags.5?true has_username:flags.3?Bool forum:flags.4?Bool user_admin_rights:flags.1?ChatAdminRights bot_admin_rights:flags.2?ChatAdminRights = RequestPeerType;
requestPeerTypeBroadcast#339bef6c flags:# creator:flags.0?true has_username:flags.3?Bool user_admin_rights:flags.1?ChatAdminRights bot_admin_rights:flags.2?ChatAdminRights = RequestPeerType;
requestPeerTypeCreateBot#3e81e078 flags:# bot_managed:flags.0?true suggested_name:flags.1?string suggested_username:flags.2?string = RequestPeerType;
```

## Used by

### Contained in 2

[`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
