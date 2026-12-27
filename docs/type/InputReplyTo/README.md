[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputReplyTo

# InputReplyTo

Contains info about a message or story to reply to

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputReplyTo/](https://tl.liveproto.dev/type/InputReplyTo/)
* Telegram docs : [core.telegram.org/type/InputReplyTo](https://core.telegram.org/type/InputReplyTo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) | `#75c1ad70` | Reply to a message |
| [`inputReplyToStory`](../../constructor/inputReplyToStory/README.md) | `#5881323a` | Reply to a story |
| [`inputReplyToMonoForum`](../../constructor/inputReplyToMonoForum/README.md) | `#69d66c45` | Used to send messages to a monoforum topic |
| [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) | `#4119b95e` |  |

## Signature

```tl
inputReplyToMessage#75c1ad70 flags:# reply_to_msg_id:int top_msg_id:flags.0?int reply_to_peer_id:flags.1?InputPeer quote_text:flags.2?string quote_entities:flags.3?Vector<MessageEntity> quote_offset:flags.4?int monoforum_peer_id:flags.5?InputPeer todo_item_id:flags.6?int poll_option:flags.7?bytes quote_rich:flags.8?Vector<RichText> = InputReplyTo;
inputReplyToStory#5881323a peer:InputPeer story_id:int = InputReplyTo;
inputReplyToMonoForum#69d66c45 monoforum_peer_id:InputPeer = InputReplyTo;
inputReplyToEphemeralMessage#4119b95e id:int = InputReplyTo;
```

## Used by

### Accepted by 10

[`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.saveDraft`](../../method/messages.saveDraft/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md) , [`messages.sendScreenshotNotification`](../../method/messages.sendScreenshotNotification/README.md)

### Contained in 1

[`draftMessage`](../../constructor/draftMessage/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
