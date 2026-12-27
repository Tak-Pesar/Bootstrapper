[Overview](../../README.md) / [Types](../../types.md) / [updates](../../types.md#updates) / Difference

# updates.Difference

Occurred changes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/updates.Difference/](https://tl.liveproto.dev/type/updates.Difference/)
* Telegram docs : [core.telegram.org/type/updates.Difference](https://core.telegram.org/type/updates.Difference)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) | `#5d75a138` | No events |
| [`updates.difference`](../../constructor/updates.difference/README.md) | `#00f49ca0` | Full list of occurred events |
| [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) | `#a8fb1981` | Incomplete list of occurred events |
| [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md) | `#4afe8f6d` | The difference is too long, and the specified state must be used to refetch updates |

## Signature

```tl
updates.differenceEmpty#5d75a138 date:int seq:int = updates.Difference;
updates.difference#f49ca0 new_messages:Vector<Message> new_encrypted_messages:Vector<EncryptedMessage> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> state:updates.State = updates.Difference;
updates.differenceSlice#a8fb1981 new_messages:Vector<Message> new_encrypted_messages:Vector<EncryptedMessage> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> intermediate_state:updates.State = updates.Difference;
updates.differenceTooLong#4afe8f6d pts:int = updates.Difference;
```

## Used by

### Returned by 1

[`updates.getDifference`](../../method/updates.getDifference/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
