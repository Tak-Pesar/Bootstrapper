[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / readParticipantDate

# readParticipantDate

Contains info about when a certain participant has read a message

```tl
readParticipantDate#4a4ff172 user_id:long date:int = ReadParticipantDate;
```

* ID : `#4a4ff172`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/readParticipantDate/](https://tl.liveproto.dev/constructor/readParticipantDate/)
* Telegram docs : [core.telegram.org/constructor/readParticipantDate](https://core.telegram.org/constructor/readParticipantDate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User ID |
| `date` | `int` | Required | When the user read the message |

## Type

[`ReadParticipantDate`](../../type/ReadParticipantDate/README.md)

## Related

[`outboxReadDate`](../../constructor/outboxReadDate/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`textDate`](../../constructor/textDate/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
