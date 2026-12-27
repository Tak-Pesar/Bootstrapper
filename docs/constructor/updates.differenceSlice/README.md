[Overview](../../README.md) / [Constructors](../../constructors.md) / [updates](../../constructors.md#updates) / differenceSlice

# updates.differenceSlice

Incomplete list of occurred events

```tl
updates.differenceSlice#a8fb1981 new_messages:Vector<Message> new_encrypted_messages:Vector<EncryptedMessage> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> intermediate_state:updates.State = updates.Difference;
```

* ID : `#a8fb1981`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates.differenceSlice/](https://tl.liveproto.dev/constructor/updates.differenceSlice/)
* Telegram docs : [core.telegram.org/constructor/updates.differenceSlice](https://core.telegram.org/constructor/updates.differenceSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `new_messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of new messages |
| `new_encrypted_messages` | `Vector<`[`EncryptedMessage`](../../type/EncryptedMessage/README.md)`>` | Required | New messages from the encrypted event sequence |
| `other_updates` | `Vector<`[`Update`](../../type/Update/README.md)`>` | Required | List of updates |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in events |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in events |
| `intermediate_state` | [`updates.State`](../../type/updates.State/README.md) | Required | Intermediary state |

## Type

[`updates.Difference`](../../type/updates.Difference/README.md)

Other constructors of this type : [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md)

## Related

[`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 8](../../layer/8/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
