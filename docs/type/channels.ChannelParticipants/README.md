[Overview](../../README.md) / [Types](../../types.md) / [channels](../../types.md#channels) / ChannelParticipants

# channels.ChannelParticipants

Channel/supergroup participants

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/channels.ChannelParticipants/](https://tl.liveproto.dev/type/channels.ChannelParticipants/)
* Telegram docs : [core.telegram.org/type/channels.ChannelParticipants](https://core.telegram.org/type/channels.ChannelParticipants)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channels.channelParticipants`](../../constructor/channels.channelParticipants/README.md) | `#9ab0feaf` | Represents multiple channel participants |
| [`channels.channelParticipantsNotModified`](../../constructor/channels.channelParticipantsNotModified/README.md) | `#f0173fe9` | No new participant info could be found |

## Signature

```tl
channels.channelParticipants#9ab0feaf count:int participants:Vector<ChannelParticipant> chats:Vector<Chat> users:Vector<User> = channels.ChannelParticipants;
channels.channelParticipantsNotModified#f0173fe9 = channels.ChannelParticipants;
```

## Used by

### Returned by 1

[`channels.getParticipants`](../../method/channels.getParticipants/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
