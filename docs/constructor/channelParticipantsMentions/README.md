[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelParticipantsMentions

# channelParticipantsMentions

```tl
channelParticipantsMentions#e04b5ceb flags:# q:flags.0?string top_msg_id:flags.1?int = ChannelParticipantsFilter;
```

* ID : `#e04b5ceb`
* Schema : API , Layer 233
* Added : [Layer 120](../../layer/120/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelParticipantsMentions/](https://tl.liveproto.dev/constructor/channelParticipantsMentions/)
* Telegram docs : [core.telegram.org/constructor/channelParticipantsMentions](https://core.telegram.org/constructor/channelParticipantsMentions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `q` | `string` | Optional `flags.0` | Filter by user name or username |
| `top_msg_id` | `int` | Optional `flags.1` | Look only for users that posted in this thread |

## Type

[`ChannelParticipantsFilter`](../../type/ChannelParticipantsFilter/README.md)

Other constructors of this type : [`channelParticipantsRecent`](../../constructor/channelParticipantsRecent/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantsKicked`](../../constructor/channelParticipantsKicked/README.md) , [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md) , [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipantsSearch`](../../constructor/channelParticipantsSearch/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md)

## Related

[`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Added
