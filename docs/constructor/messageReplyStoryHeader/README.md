[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageReplyStoryHeader

# messageReplyStoryHeader

Represents a reply to a story

```tl
messageReplyStoryHeader#e5af939 peer:Peer story_id:int = MessageReplyHeader;
```

* ID : `#0e5af939`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageReplyStoryHeader/](https://tl.liveproto.dev/constructor/messageReplyStoryHeader/)
* Telegram docs : [core.telegram.org/constructor/messageReplyStoryHeader](https://core.telegram.org/constructor/messageReplyStoryHeader)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Sender of the story |
| `story_id` | `int` | Required | Story ID |

## Type

[`MessageReplyHeader`](../../type/MessageReplyHeader/README.md)

Other constructors of this type : [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md)

## Related

[`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`messageFwdHeader`](../../constructor/messageFwdHeader/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`storyFwdHeader`](../../constructor/storyFwdHeader/README.md) , [`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`inputReplyToStory`](../../constructor/inputReplyToStory/README.md) , [`updateQuickReplyMessage`](../../constructor/updateQuickReplyMessage/README.md)

## Layer history

* [Layer 174](../../layer/174/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
