[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelParticipantSelf

# channelParticipantSelf

Myself

```tl
channelParticipantSelf#a9478a1a flags:# via_request:flags.0?true user_id:long inviter_id:long date:int subscription_until_date:flags.1?int rank:flags.2?string = ChannelParticipant;
```

* ID : `#a9478a1a`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelParticipantSelf/](https://tl.liveproto.dev/constructor/channelParticipantSelf/)
* Telegram docs : [core.telegram.org/constructor/channelParticipantSelf](https://core.telegram.org/constructor/channelParticipantSelf)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `via_request` | `true` | Flag `flags.0` | Whether I joined upon specific approval of an admin |
| `user_id` | `long` | Required | User ID |
| `inviter_id` | `long` | Required | User that invited me to the channel/supergroup |
| `date` | `int` | Required | When did I join the channel/supergroup |
| `subscription_until_date` | `int` | Optional `flags.1` | If set, contains the expiration date of the current Telegram Star subscription period for the specified participant |
| `rank` | `string` | Optional `flags.2` | The participant's tag |

## Type

[`ChannelParticipant`](../../type/ChannelParticipant/README.md)

Other constructors of this type : [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md)

## Related

[`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantAdmin`](../../constructor/channelParticipantAdmin/README.md) , [`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantsBanned`](../../constructor/channelParticipantsBanned/README.md) , [`channelParticipantsBots`](../../constructor/channelParticipantsBots/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
