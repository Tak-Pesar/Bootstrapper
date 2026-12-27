[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EphemeralMessage

# EphemeralMessage

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EphemeralMessage/](https://tl.liveproto.dev/type/EphemeralMessage/)
* Telegram docs : [core.telegram.org/type/EphemeralMessage](https://core.telegram.org/type/EphemeralMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) | `#dd27bee9` |  |

## Signature

```tl
ephemeralMessage#dd27bee9 flags:# out:flags.0?true welcome_template:flags.5?true invert_media:flags.7?true noforwards:flags.12?true id:int from_id:Peer peer_id:flags.9?Peer receiver_id:long top_msg_id:flags.1?int date:int message:string entities:flags.2?Vector<MessageEntity> media:flags.3?MessageMedia reply_markup:flags.4?ReplyMarkup reply_to:flags.6?MessageReplyHeader rich_message:flags.8?RichMessage chat_instance:flags.10?long anchor_msg_id:flags.11?int = EphemeralMessage;
```

## Used by

### Contained in 4

[`ephemeral.welcomeMessages`](../../constructor/ephemeral.welcomeMessages/README.md) , [`updateEditEphemeralMessage`](../../constructor/updateEditEphemeralMessage/README.md) , [`updateEphemeralBotCallbackQuery`](../../constructor/updateEphemeralBotCallbackQuery/README.md) , [`updateNewEphemeralMessage`](../../constructor/updateNewEphemeralMessage/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
