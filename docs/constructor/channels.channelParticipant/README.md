[Overview](../../README.md) / [Constructors](../../constructors.md) / [channels](../../constructors.md#channels) / channelParticipant

# channels.channelParticipant

Represents a channel participant

```tl
channels.channelParticipant#dfb80317 participant:ChannelParticipant chats:Vector<Chat> users:Vector<User> = channels.ChannelParticipant;
```

* ID : `#dfb80317`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channels.channelParticipant/](https://tl.liveproto.dev/constructor/channels.channelParticipant/)
* Telegram docs : [core.telegram.org/constructor/channels.channelParticipant](https://core.telegram.org/constructor/channels.channelParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `participant` | [`ChannelParticipant`](../../type/ChannelParticipant/README.md) | Required | The channel participant |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`channels.ChannelParticipant`](../../type/channels.ChannelParticipant/README.md)

## Related

[`channels.channelParticipants`](../../constructor/channels.channelParticipants/README.md) , [`channels.channelParticipantsNotModified`](../../constructor/channels.channelParticipantsNotModified/README.md)

## Layer history

* [Layer 126](../../layer/126/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
