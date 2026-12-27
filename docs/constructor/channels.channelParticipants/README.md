[Overview](../../README.md) / [Constructors](../../constructors.md) / [channels](../../constructors.md#channels) / channelParticipants

# channels.channelParticipants

Represents multiple channel participants

```tl
channels.channelParticipants#9ab0feaf count:int participants:Vector<ChannelParticipant> chats:Vector<Chat> users:Vector<User> = channels.ChannelParticipants;
```

* ID : `#9ab0feaf`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channels.channelParticipants/](https://tl.liveproto.dev/constructor/channels.channelParticipants/)
* Telegram docs : [core.telegram.org/constructor/channels.channelParticipants](https://core.telegram.org/constructor/channels.channelParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of participants that correspond to the given query |
| `participants` | `Vector<`[`ChannelParticipant`](../../type/ChannelParticipant/README.md)`>` | Required | Participants |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in participant info |

## Type

[`channels.ChannelParticipants`](../../type/channels.ChannelParticipants/README.md)

Other constructors of this type : [`channels.channelParticipantsNotModified`](../../constructor/channels.channelParticipantsNotModified/README.md)

## Related

[`channels.channelParticipant`](../../constructor/channels.channelParticipant/README.md) , [`channels.channelParticipantsNotModified`](../../constructor/channels.channelParticipantsNotModified/README.md)

## Layer history

* [Layer 126](../../layer/126/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
