[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelParticipantsFilter

# ChannelParticipantsFilter

Filter for fetching channel participants

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelParticipantsFilter/](https://tl.liveproto.dev/type/ChannelParticipantsFilter/)
* Telegram docs : [core.telegram.org/type/ChannelParticipantsFilter](https://core.telegram.org/type/ChannelParticipantsFilter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelParticipantsRecent`](../../constructor/channelParticipantsRecent/README.md) | `#de3f3c79` | Fetch only recent participants |
| [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) | `#b4608969` | Fetch only admin participants |
| [`channelParticipantsKicked`](../../constructor/channelParticipantsKicked/README.md) | `#a3b54985` | Fetch only kicked participants |
| [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md) | `#b0d1865b` | Fetch only bot participants |
| [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) | `#1427a5e1` | Fetch only banned participants |
| [`channelParticipantsSearch`](../../constructor/channelParticipantsSearch/README.md) | `#0656ac4b` | Query participants by name |
| [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md) | `#bb6ae88d` | Fetch only participants that are also contacts |
| [`channelParticipantsMentions`](../../constructor/channelParticipantsMentions/README.md) | `#e04b5ceb` |  |

## Signature

```tl
channelParticipantsRecent#de3f3c79 = ChannelParticipantsFilter;
channelParticipantsAdmins#b4608969 = ChannelParticipantsFilter;
channelParticipantsKicked#a3b54985 q:string = ChannelParticipantsFilter;
channelParticipantsBots#b0d1865b = ChannelParticipantsFilter;
channelParticipantsBanned#1427a5e1 q:string = ChannelParticipantsFilter;
channelParticipantsSearch#656ac4b q:string = ChannelParticipantsFilter;
channelParticipantsContacts#bb6ae88d q:string = ChannelParticipantsFilter;
channelParticipantsMentions#e04b5ceb flags:# q:flags.0?string top_msg_id:flags.1?int = ChannelParticipantsFilter;
```

## Used by

### Accepted by 1

[`channels.getParticipants`](../../method/channels.getParticipants/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
