[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / ephemeralMessage

# ephemeralMessage

```tl
ephemeralMessage#dd27bee9 flags:# out:flags.0?true welcome_template:flags.5?true invert_media:flags.7?true noforwards:flags.12?true id:int from_id:Peer peer_id:flags.9?Peer receiver_id:long top_msg_id:flags.1?int date:int message:string entities:flags.2?Vector<MessageEntity> media:flags.3?MessageMedia reply_markup:flags.4?ReplyMarkup reply_to:flags.6?MessageReplyHeader rich_message:flags.8?RichMessage chat_instance:flags.10?long anchor_msg_id:flags.11?int = EphemeralMessage;
```

* ID : `#dd27bee9`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/ephemeralMessage/](https://tl.liveproto.dev/constructor/ephemeralMessage/)
* Telegram docs : [core.telegram.org/constructor/ephemeralMessage](https://core.telegram.org/constructor/ephemeralMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `out` | `true` | Flag `flags.0` |  |
| `welcome_template` | `true` | Flag `flags.5` |  |
| `invert_media` | `true` | Flag `flags.7` |  |
| `noforwards` | `true` | Flag `flags.12` |  |
| `id` | `int` | Required |  |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Required |  |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.9` |  |
| `receiver_id` | `long` | Required |  |
| `top_msg_id` | `int` | Optional `flags.1` |  |
| `date` | `int` | Required |  |
| `message` | `string` | Required |  |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.2` |  |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.3` |  |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.4` |  |
| `reply_to` | [`MessageReplyHeader`](../../type/MessageReplyHeader/README.md) | Optional `flags.6` |  |
| `rich_message` | [`RichMessage`](../../type/RichMessage/README.md) | Optional `flags.8` |  |
| `chat_instance` | `long` | Optional `flags.10` |  |
| `anchor_msg_id` | `int` | Optional `flags.11` |  |

## Type

[`EphemeralMessage`](../../type/EphemeralMessage/README.md)

## Related

[`updateDeleteEphemeralMessages`](../../constructor/updateDeleteEphemeralMessages/README.md) , [`updateEditEphemeralMessage`](../../constructor/updateEditEphemeralMessage/README.md) , [`updateNewEphemeralMessage`](../../constructor/updateNewEphemeralMessage/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Added
