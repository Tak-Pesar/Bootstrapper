[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / saveDraft

# messages.saveDraft

Save a message draft associated to a chat

```tl
messages.saveDraft#ad0fa15c flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo peer:InputPeer message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia effect:flags.7?long suggested_post:flags.8?SuggestedPost rich_message:flags.9?InputRichMessage = Bool;
```

* ID : `#ad0fa15c`
* Schema : API , Layer 233
* Added : [Layer 53](../../layer/53/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.saveDraft/](https://tl.liveproto.dev/method/messages.saveDraft/)
* Telegram docs : [core.telegram.org/method/messages.saveDraft](https://core.telegram.org/method/messages.saveDraft)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_webpage` | `true` | Flag `flags.1` | Disable generation of the webpage preview |
| `invert_media` | `true` | Flag `flags.6` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.4` | If set, indicates that the message should be sent in reply to the specified message or story |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Destination of the message that should be sent |
| `message` | `string` | Required | The draft |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for styled text |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.5` | Attached media |
| `effect` | `long` | Optional `flags.7` | Specifies a message effect to use for the message |
| `suggested_post` | [`SuggestedPost`](../../type/SuggestedPost/README.md) | Optional `flags.8` | Used to suggest a post to a channel, see here for more info on the full flow |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.9` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.clearAllDrafts`](../../method/messages.clearAllDrafts/README.md) , [`messages.getAllDrafts`](../../method/messages.getAllDrafts/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Added
