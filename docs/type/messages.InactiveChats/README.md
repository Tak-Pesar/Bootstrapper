[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / InactiveChats

# messages.InactiveChats

Inactive chat list

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.InactiveChats/](https://tl.liveproto.dev/type/messages.InactiveChats/)
* Telegram docs : [core.telegram.org/type/messages.InactiveChats](https://core.telegram.org/type/messages.InactiveChats)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.inactiveChats`](../../constructor/messages.inactiveChats/README.md) | `#a927fec5` | Inactive chat list |

## Signature

```tl
messages.inactiveChats#a927fec5 dates:Vector<int> chats:Vector<Chat> users:Vector<User> = messages.InactiveChats;
```

## Used by

### Returned by 1

[`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
