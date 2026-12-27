[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / joinAsPeers

# phone.joinAsPeers

Contains the peers that may be used to join a video chat/livestream, see joining on behalf of owned channels

```tl
phone.joinAsPeers#afe5623f peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = phone.JoinAsPeers;
```

* ID : `#afe5623f`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.joinAsPeers/](https://tl.liveproto.dev/constructor/phone.joinAsPeers/)
* Telegram docs : [core.telegram.org/constructor/phone.joinAsPeers](https://core.telegram.org/constructor/phone.joinAsPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | Peers |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the peers vector |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the peers vector |

## Type

[`phone.JoinAsPeers`](../../type/phone.JoinAsPeers/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
