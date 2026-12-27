[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / PeerDialogs

# messages.PeerDialogs

List of dialogs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.PeerDialogs/](https://tl.liveproto.dev/type/messages.PeerDialogs/)
* Telegram docs : [core.telegram.org/type/messages.PeerDialogs](https://core.telegram.org/type/messages.PeerDialogs)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) | `#3371c354` | Dialog info of multiple peers |

## Signature

```tl
messages.peerDialogs#3371c354 dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> state:updates.State = messages.PeerDialogs;
```

## Used by

### Returned by 2

[`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
