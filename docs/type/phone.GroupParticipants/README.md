[Overview](../../README.md) / [Types](../../types.md) / [phone](../../types.md#phone) / GroupParticipants

# phone.GroupParticipants

Info about the participants of a group call or livestream

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/phone.GroupParticipants/](https://tl.liveproto.dev/type/phone.GroupParticipants/)
* Telegram docs : [core.telegram.org/type/phone.GroupParticipants](https://core.telegram.org/type/phone.GroupParticipants)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) | `#f47751b6` | Contains a page of group call participants, see getting info about a group call |

## Signature

```tl
phone.groupParticipants#f47751b6 count:int participants:Vector<GroupCallParticipant> next_offset:string chats:Vector<Chat> users:Vector<User> version:int = phone.GroupParticipants;
```

## Used by

### Returned by 1

[`phone.getGroupParticipants`](../../method/phone.getGroupParticipants/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
