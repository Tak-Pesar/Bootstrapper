[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelParticipant

# channelParticipant

Channel/supergroup participant

```tl
channelParticipant#1bd54456 flags:# user_id:long date:int subscription_until_date:flags.0?int rank:flags.2?string = ChannelParticipant;
```

* ID : `#1bd54456`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelParticipant/](https://tl.liveproto.dev/constructor/channelParticipant/)
* Telegram docs : [core.telegram.org/constructor/channelParticipant](https://core.telegram.org/constructor/channelParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | `long` | Required | Participant user ID |
| `date` | `int` | Required | Date joined |
| `subscription_until_date` | `int` | Optional `flags.0` | If set, contains the expiration date of the current Telegram Star subscription period for the specified participant |
| `rank` | `string` | Optional `flags.2` | The participant's tag |

## Type

[`ChannelParticipant`](../../type/ChannelParticipant/README.md)

Other constructors of this type : [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md)

## Related

[`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
