[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReadParticipantDate

# ReadParticipantDate

Contains info about when a certain participant has read a message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReadParticipantDate/](https://tl.liveproto.dev/type/ReadParticipantDate/)
* Telegram docs : [core.telegram.org/type/ReadParticipantDate](https://core.telegram.org/type/ReadParticipantDate)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`readParticipantDate`](../../constructor/readParticipantDate/README.md) | `#4a4ff172` | Contains info about when a certain participant has read a message |

## Signature

```tl
readParticipantDate#4a4ff172 user_id:long date:int = ReadParticipantDate;
```

## Used by

### Returned by 1

[`messages.getMessageReadParticipants`](../../method/messages.getMessageReadParticipants/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
