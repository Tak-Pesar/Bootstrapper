[Overview](../../README.md) / [Constructors](../../constructors.md) / [updates](../../constructors.md#updates) / channelDifference

# updates.channelDifference

The new updates

```tl
updates.channelDifference#2064674e flags:# final:flags.0?true pts:int timeout:flags.1?int new_messages:Vector<Message> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> = updates.ChannelDifference;
```

* ID : `#2064674e`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates.channelDifference/](https://tl.liveproto.dev/constructor/updates.channelDifference/)
* Telegram docs : [core.telegram.org/constructor/updates.channelDifference](https://core.telegram.org/constructor/updates.channelDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `final` | `true` | Flag `flags.0` | Whether there are more updates to be fetched using getDifference, starting from the provided pts |
| `pts` | `int` | Required | The PTS from which to start getting updates the next time |
| `timeout` | `int` | Optional `flags.1` | Clients are supposed to refetch the channel difference after timeout seconds have elapsed, if the user is currently viewing the chat, see here for more info |
| `new_messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | New messages |
| `other_updates` | `Vector<`[`Update`](../../type/Update/README.md)`>` | Required | Other updates |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`updates.ChannelDifference`](../../type/updates.ChannelDifference/README.md)

Other constructors of this type : [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md)

## Related

[`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
