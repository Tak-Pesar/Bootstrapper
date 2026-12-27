[Overview](../../README.md) / [Constructors](../../constructors.md) / [updates](../../constructors.md#updates) / channelDifferenceTooLong

# updates.channelDifferenceTooLong

The passed pts is too old: one or more updates starting from the specified PTS were deleted from the message box of this channel

```tl
updates.channelDifferenceTooLong#a4bcc6fe flags:# final:flags.0?true timeout:flags.1?int dialog:Dialog messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = updates.ChannelDifference;
```

* ID : `#a4bcc6fe`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates.channelDifferenceTooLong/](https://tl.liveproto.dev/constructor/updates.channelDifferenceTooLong/)
* Telegram docs : [core.telegram.org/constructor/updates.channelDifferenceTooLong](https://core.telegram.org/constructor/updates.channelDifferenceTooLong)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `final` | `true` | Flag `flags.0` | Whether there are more updates that must be fetched (always set) |
| `timeout` | `int` | Optional `flags.1` | Clients are supposed to refetch the channel difference after timeout seconds have elapsed |
| `dialog` | [`Dialog`](../../type/Dialog/README.md) | Required | Dialog containing the latest PTS that can be used to reset the channel state |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | The latest messages (not starting from the passed pts, just the latest messages) |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats from messages |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users from messages |

## Type

[`updates.ChannelDifference`](../../type/updates.ChannelDifference/README.md)

Other constructors of this type : [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md)

## Related

[`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
