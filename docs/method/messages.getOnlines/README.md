[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getOnlines

# messages.getOnlines

Get count of online users in a chat

```tl
messages.getOnlines#6e2be050 peer:InputPeer = ChatOnlines;
```

* ID : `#6e2be050`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getOnlines/](https://tl.liveproto.dev/method/messages.getOnlines/)
* Telegram docs : [core.telegram.org/method/messages.getOnlines](https://core.telegram.org/method/messages.getOnlines)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat |

## Result

[`ChatOnlines`](../../type/ChatOnlines/README.md)

Constructors that can be returned : [`chatOnlines`](../../constructor/chatOnlines/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
