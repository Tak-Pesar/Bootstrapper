[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / groupParticipants

# phone.groupParticipants

Contains a page of group call participants, see getting info about a group call

```tl
phone.groupParticipants#f47751b6 count:int participants:Vector<GroupCallParticipant> next_offset:string chats:Vector<Chat> users:Vector<User> version:int = phone.GroupParticipants;
```

* ID : `#f47751b6`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.groupParticipants/](https://tl.liveproto.dev/constructor/phone.groupParticipants/)
* Telegram docs : [core.telegram.org/constructor/phone.groupParticipants](https://core.telegram.org/constructor/phone.groupParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Number of participants |
| `participants` | `Vector<`[`GroupCallParticipant`](../../type/GroupCallParticipant/README.md)`>` | Required | List of participants |
| `next_offset` | `string` | Required | If not empty, the specified list of participants is partial, and more participants can be fetched specifying this parameter as offset in [phone.getGroupParticipants](../../method/phone.getGroupParticipants/README.md) |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `version` | `int` | Required | Current participant-list version, used to apply and detect gaps in versioned [updateGroupCallParticipants](../../constructor/updateGroupCallParticipants/README.md) updates |

## Type

[`phone.GroupParticipants`](../../type/phone.GroupParticipants/README.md)

## Related

[`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) , [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
