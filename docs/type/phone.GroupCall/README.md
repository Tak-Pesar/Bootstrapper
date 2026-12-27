[Overview](../../README.md) / [Types](../../types.md) / [phone](../../types.md#phone) / GroupCall

# phone.GroupCall

Contains info about a group call, and partial info about its participants

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/phone.GroupCall/](https://tl.liveproto.dev/type/phone.GroupCall/)
* Telegram docs : [core.telegram.org/type/phone.GroupCall](https://core.telegram.org/type/phone.GroupCall)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phone.groupCall`](../../constructor/phone.groupCall/README.md) | `#9e727aad` | Contains group call information and an initial participant page, see getting info about a group call |

## Signature

```tl
phone.groupCall#9e727aad call:GroupCall participants:Vector<GroupCallParticipant> participants_next_offset:string chats:Vector<Chat> users:Vector<User> = phone.GroupCall;
```

## Used by

### Returned by 1

[`phone.getGroupCall`](../../method/phone.getGroupCall/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
