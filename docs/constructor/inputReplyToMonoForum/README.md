[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputReplyToMonoForum

# inputReplyToMonoForum

Used to send messages to a monoforum topic

```tl
inputReplyToMonoForum#69d66c45 monoforum_peer_id:InputPeer = InputReplyTo;
```

* ID : `#69d66c45`
* Schema : API , Layer 233
* Added : [Layer 204](../../layer/204/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputReplyToMonoForum/](https://tl.liveproto.dev/constructor/inputReplyToMonoForum/)
* Telegram docs : [core.telegram.org/constructor/inputReplyToMonoForum](https://core.telegram.org/constructor/inputReplyToMonoForum)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `monoforum_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The topic ID |

## Type

[`InputReplyTo`](../../type/InputReplyTo/README.md)

Other constructors of this type : [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`inputReplyToStory`](../../constructor/inputReplyToStory/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md)

## Related

[`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`inputReplyToStory`](../../constructor/inputReplyToStory/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) , [`monoForumDialog`](../../constructor/monoForumDialog/README.md) , [`inputNotifyForumTopic`](../../constructor/inputNotifyForumTopic/README.md) , [`inputQuickReplyShortcut`](../../constructor/inputQuickReplyShortcut/README.md) , [`inputQuickReplyShortcutId`](../../constructor/inputQuickReplyShortcutId/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Added
