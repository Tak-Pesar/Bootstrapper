[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallMessage

# groupCallMessage

Represents an in-call message , emoji reaction, paid live story comment or standalone paid live story donation

```tl
groupCallMessage#1a8afc7e flags:# from_admin:flags.1?true id:int from_id:Peer date:int message:TextWithEntities paid_message_stars:flags.0?long = GroupCallMessage;
```

* ID : `#1a8afc7e`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallMessage/](https://tl.liveproto.dev/constructor/groupCallMessage/)
* Telegram docs : [core.telegram.org/constructor/groupCallMessage](https://core.telegram.org/constructor/groupCallMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `from_admin` | `true` | Flag `flags.1` | Whether the message was sent by a group call admin |
| `id` | `int` | Required | Message ID |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Required | Displayed message author |
| `date` | `int` | Required | Message date |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Message text or emoji reaction; empty for standalone paid live story donations. Must be at most group\_call\_message\_length\_limit UTF-8 characters long. For paid chats, use stars\_groupcall\_message\_limits to source limits according to the passed value of paid\_message\_stars, instead |
| `paid_message_stars` | `long` | Optional `flags.0` | Number of Telegram Stars donated with the message or standalone donation |

## Type

[`GroupCallMessage`](../../type/GroupCallMessage/README.md)

## Related

[`messageActionGroupCall`](../../constructor/messageActionGroupCall/README.md) , [`updateGroupCallMessage`](../../constructor/updateGroupCallMessage/README.md) , [`inputGroupCallInviteMessage`](../../constructor/inputGroupCallInviteMessage/README.md) , [`messageActionGroupCallScheduled`](../../constructor/messageActionGroupCallScheduled/README.md) , [`updateDeleteGroupCallMessages`](../../constructor/updateDeleteGroupCallMessages/README.md) , [`updateGroupCallEncryptedMessage`](../../constructor/updateGroupCallEncryptedMessage/README.md) , [`messageActionInviteToGroupCall`](../../constructor/messageActionInviteToGroupCall/README.md) , [`groupCall`](../../constructor/groupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
