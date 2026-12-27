[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputReplyToMessage

# inputReplyToMessage

Reply to a message

```tl
inputReplyToMessage#75c1ad70 flags:# reply_to_msg_id:int top_msg_id:flags.0?int reply_to_peer_id:flags.1?InputPeer quote_text:flags.2?string quote_entities:flags.3?Vector<MessageEntity> quote_offset:flags.4?int monoforum_peer_id:flags.5?InputPeer todo_item_id:flags.6?int poll_option:flags.7?bytes quote_rich:flags.8?Vector<RichText> = InputReplyTo;
```

* ID : `#75c1ad70`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputReplyToMessage/](https://tl.liveproto.dev/constructor/inputReplyToMessage/)
* Telegram docs : [core.telegram.org/constructor/inputReplyToMessage](https://core.telegram.org/constructor/inputReplyToMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reply_to_msg_id` | `int` | Required | The message ID to reply to |
| `top_msg_id` | `int` | Optional `flags.0` | This field must contain the topic ID only when replying to messages in forum topics different from the "General" topic (i.e. reply\_to\_msg\_id is set and reply\_to\_msg\_id != topicID and topicID != 1). If the replied-to message is deleted before the method finishes execution, the value in this field will be used to send the message to the correct topic, instead of the "General" topic |
| `reply_to_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | Used to reply to messages sent to another chat (specified here), can only be used for non-protected chats and messages |
| `quote_text` | `string` | Optional `flags.2` | Used to quote-reply to only a certain section (specified here) of the original message. The maximum UTF-8 length for quotes is specified in the quote\_length\_max config key |
| `quote_entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for styled text from the quote\_text field |
| `quote_offset` | `int` | Optional `flags.4` | Offset of the message quote\_text within the original message (in UTF-16 code units) |
| `monoforum_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.5` | Must be set to the ID of the topic when replying to a message within a monoforum topic |
| `todo_item_id` | `int` | Optional `flags.6` | Can be set to reply to the specified item of a todo list |
| `poll_option` | `bytes` | Optional `flags.7` | If set, sends the message as a reply to a specific poll answer option , containing the option bytes of the desired answer |
| `quote_rich` | `Vector<`[`RichText`](../../type/RichText/README.md)`>` | Optional `flags.8` |  |

## Type

[`InputReplyTo`](../../type/InputReplyTo/README.md)

Other constructors of this type : [`inputReplyToStory`](../../constructor/inputReplyToStory/README.md) , [`inputReplyToMonoForum`](../../constructor/inputReplyToMonoForum/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md)

## Related

[`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) , [`inputReplyToStory`](../../constructor/inputReplyToStory/README.md) , [`inputReplyToMonoForum`](../../constructor/inputReplyToMonoForum/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md) , [`inputRichMessage`](../../constructor/inputRichMessage/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 208](../../layer/208/README.md) : Changed
* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
