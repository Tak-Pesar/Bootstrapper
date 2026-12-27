[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / groupCall

# phone.groupCall

Contains group call information and an initial participant page, see getting info about a group call

```tl
phone.groupCall#9e727aad call:GroupCall participants:Vector<GroupCallParticipant> participants_next_offset:string chats:Vector<Chat> users:Vector<User> = phone.GroupCall;
```

* ID : `#9e727aad`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.groupCall/](https://tl.liveproto.dev/constructor/phone.groupCall/)
* Telegram docs : [core.telegram.org/constructor/phone.groupCall](https://core.telegram.org/constructor/phone.groupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`GroupCall`](../../type/GroupCall/README.md) | Required | Info about the group call |
| `participants` | `Vector<`[`GroupCallParticipant`](../../type/GroupCallParticipant/README.md)`>` | Required | A partial list of participants |
| `participants_next_offset` | `string` | Required | Next offset to use when fetching the remaining participants using [phone.getGroupParticipants](../../method/phone.getGroupParticipants/README.md) |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the participants vector |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the participants vector |

## Type

[`phone.GroupCall`](../../type/phone.GroupCall/README.md)

## Related

[`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) , [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md) , [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) , [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
