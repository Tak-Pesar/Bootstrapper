[Overview](../../README.md) / [Types](../../types.md) / [channels](../../types.md#channels) / ChannelParticipant

# channels.ChannelParticipant

Channel participant

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/channels.ChannelParticipant/](https://tl.liveproto.dev/type/channels.ChannelParticipant/)
* Telegram docs : [core.telegram.org/type/channels.ChannelParticipant](https://core.telegram.org/type/channels.ChannelParticipant)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channels.channelParticipant`](../../constructor/channels.channelParticipant/README.md) | `#dfb80317` | Represents a channel participant |

## Signature

```tl
channels.channelParticipant#dfb80317 participant:ChannelParticipant chats:Vector<Chat> users:Vector<User> = channels.ChannelParticipant;
```

## Used by

### Returned by 1

[`channels.getParticipant`](../../method/channels.getParticipant/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
