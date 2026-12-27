[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / RequestedPeer

# RequestedPeer

Info about a peer, shared by a user with the currently logged in bot using [messages.sendBotRequestedPeer](../../method/messages.sendBotRequestedPeer/README.md)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/RequestedPeer/](https://tl.liveproto.dev/type/RequestedPeer/)
* Telegram docs : [core.telegram.org/type/RequestedPeer](https://core.telegram.org/type/RequestedPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md) | `#d62ff46a` | Info about a user, shared by a user with the currently logged in bot using messages.sendBotRequestedPeer |
| [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md) | `#7307544f` | Info about a chat, shared by a user with the currently logged in bot using messages.sendBotRequestedPeer |
| [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md) | `#8ba403e4` | Info about a channel/supergroup, shared by a user with the currently logged in bot using messages.sendBotRequestedPeer |

## Signature

```tl
requestedPeerUser#d62ff46a flags:# user_id:long first_name:flags.0?string last_name:flags.0?string username:flags.1?string photo:flags.2?Photo = RequestedPeer;
requestedPeerChat#7307544f flags:# chat_id:long title:flags.0?string photo:flags.2?Photo = RequestedPeer;
requestedPeerChannel#8ba403e4 flags:# channel_id:long title:flags.0?string username:flags.1?string photo:flags.2?Photo = RequestedPeer;
```

## Used by

### Contained in 1

[`messageActionRequestedPeerSentMe`](../../constructor/messageActionRequestedPeerSentMe/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
