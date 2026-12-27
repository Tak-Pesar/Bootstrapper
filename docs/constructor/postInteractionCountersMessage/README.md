[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / postInteractionCountersMessage

# postInteractionCountersMessage

Interaction counters for a message

```tl
postInteractionCountersMessage#e7058e7f msg_id:int views:int forwards:int reactions:int = PostInteractionCounters;
```

* ID : `#e7058e7f`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/postInteractionCountersMessage/](https://tl.liveproto.dev/constructor/postInteractionCountersMessage/)
* Telegram docs : [core.telegram.org/constructor/postInteractionCountersMessage](https://core.telegram.org/constructor/postInteractionCountersMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_id` | `int` | Required | Message ID |
| `views` | `int` | Required | Number of views |
| `forwards` | `int` | Required | Number of forwards to public channels |
| `reactions` | `int` | Required | Number of reactions |

## Type

[`PostInteractionCounters`](../../type/PostInteractionCounters/README.md)

Other constructors of this type : [`postInteractionCountersStory`](../../constructor/postInteractionCountersStory/README.md)

## Related

[`postInteractionCountersStory`](../../constructor/postInteractionCountersStory/README.md) , [`sendMessageEmojiInteraction`](../../constructor/sendMessageEmojiInteraction/README.md) , [`messageActionSuggestedPostApproval`](../../constructor/messageActionSuggestedPostApproval/README.md) , [`messageActionSuggestedPostRefund`](../../constructor/messageActionSuggestedPostRefund/README.md) , [`messageActionSuggestedPostSuccess`](../../constructor/messageActionSuggestedPostSuccess/README.md) , [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
