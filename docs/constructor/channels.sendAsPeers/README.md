[Overview](../../README.md) / [Constructors](../../constructors.md) / [channels](../../constructors.md#channels) / sendAsPeers

# channels.sendAsPeers

A list of peers that can be used to send messages in a specific group

```tl
channels.sendAsPeers#f496b0c6 peers:Vector<SendAsPeer> chats:Vector<Chat> users:Vector<User> = channels.SendAsPeers;
```

* ID : `#f496b0c6`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channels.sendAsPeers/](https://tl.liveproto.dev/constructor/channels.sendAsPeers/)
* Telegram docs : [core.telegram.org/constructor/channels.sendAsPeers](https://core.telegram.org/constructor/channels.sendAsPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peers` | `Vector<`[`SendAsPeer`](../../type/SendAsPeer/README.md)`>` | Required | Peers that can be used to send messages to the group |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`channels.SendAsPeers`](../../type/channels.SendAsPeers/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Added
