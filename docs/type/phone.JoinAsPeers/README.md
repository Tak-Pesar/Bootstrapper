[Overview](../../README.md) / [Types](../../types.md) / [phone](../../types.md#phone) / JoinAsPeers

# phone.JoinAsPeers

A list of peers that can be used to join a group call, presenting yourself as a specific user/channel

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/phone.JoinAsPeers/](https://tl.liveproto.dev/type/phone.JoinAsPeers/)
* Telegram docs : [core.telegram.org/type/phone.JoinAsPeers](https://core.telegram.org/type/phone.JoinAsPeers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phone.joinAsPeers`](../../constructor/phone.joinAsPeers/README.md) | `#afe5623f` | Contains the peers that may be used to join a video chat/livestream, see joining on behalf of owned channels |

## Signature

```tl
phone.joinAsPeers#afe5623f peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = phone.JoinAsPeers;
```

## Used by

### Returned by 1

[`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
