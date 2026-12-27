[Overview](../../README.md) / [Types](../../types.md) / [channels](../../types.md#channels) / SendAsPeers

# channels.SendAsPeers

A list of peers that can be used to send messages in a specific group

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/channels.SendAsPeers/](https://tl.liveproto.dev/type/channels.SendAsPeers/)
* Telegram docs : [core.telegram.org/type/channels.SendAsPeers](https://core.telegram.org/type/channels.SendAsPeers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channels.sendAsPeers`](../../constructor/channels.sendAsPeers/README.md) | `#f496b0c6` | A list of peers that can be used to send messages in a specific group |

## Signature

```tl
channels.sendAsPeers#f496b0c6 peers:Vector<SendAsPeer> chats:Vector<Chat> users:Vector<User> = channels.SendAsPeers;
```

## Used by

### Returned by 1

[`channels.getSendAs`](../../method/channels.getSendAs/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
