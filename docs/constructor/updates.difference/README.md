[Overview](../../README.md) / [Constructors](../../constructors.md) / [updates](../../constructors.md#updates) / difference

# updates.difference

Full list of occurred events

```tl
updates.difference#f49ca0 new_messages:Vector<Message> new_encrypted_messages:Vector<EncryptedMessage> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> state:updates.State = updates.Difference;
```

* ID : `#00f49ca0`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates.difference/](https://tl.liveproto.dev/constructor/updates.difference/)
* Telegram docs : [core.telegram.org/constructor/updates.difference](https://core.telegram.org/constructor/updates.difference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `new_messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of new messages |
| `new_encrypted_messages` | `Vector<`[`EncryptedMessage`](../../type/EncryptedMessage/README.md)`>` | Required | List of new encrypted secret chat messages |
| `other_updates` | `Vector<`[`Update`](../../type/Update/README.md)`>` | Required | List of updates |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in events |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in events |
| `state` | [`updates.State`](../../type/updates.State/README.md) | Required | Current state |

## Type

[`updates.Difference`](../../type/updates.Difference/README.md)

Other constructors of this type : [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md)

## Related

[`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 8](../../layer/8/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
