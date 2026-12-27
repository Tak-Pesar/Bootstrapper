[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputReplyToStory

# inputReplyToStory

Reply to a story

```tl
inputReplyToStory#5881323a peer:InputPeer story_id:int = InputReplyTo;
```

* ID : `#5881323a`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputReplyToStory/](https://tl.liveproto.dev/constructor/inputReplyToStory/)
* Telegram docs : [core.telegram.org/constructor/inputReplyToStory](https://core.telegram.org/constructor/inputReplyToStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Sender of the story |
| `story_id` | `int` | Required | ID of the story to reply to |

## Type

[`InputReplyTo`](../../type/InputReplyTo/README.md)

Other constructors of this type : [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`inputReplyToMonoForum`](../../constructor/inputReplyToMonoForum/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md)

## Related

[`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) , [`inputReplyToMonoForum`](../../constructor/inputReplyToMonoForum/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md) , [`inputQuickReplyShortcut`](../../constructor/inputQuickReplyShortcut/README.md) , [`messageReplyStoryHeader`](../../constructor/messageReplyStoryHeader/README.md)

## Layer history

* [Layer 174](../../layer/174/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
