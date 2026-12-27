[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pollAnswer

# pollAnswer

A possible answer of a poll

```tl
pollAnswer#4b7d786a flags:# text:TextWithEntities option:bytes media:flags.0?MessageMedia added_by:flags.1?Peer date:flags.1?int = PollAnswer;
```

* ID : `#4b7d786a`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pollAnswer/](https://tl.liveproto.dev/constructor/pollAnswer/)
* Telegram docs : [core.telegram.org/constructor/pollAnswer](https://core.telegram.org/constructor/pollAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Textual representation of the answer (only Premium users can use custom emoji entities here) |
| `option` | `bytes` | Required | The param that has to be passed to [messages.sendVote](../../method/messages.sendVote/README.md) |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.0` | Optional media attachment displayed alongside the answer |
| `added_by` | [`Peer`](../../type/Peer/README.md) | Optional `flags.1` | The peer who added this answer; only set for answers dynamically added to an open-answer poll, see polls |
| `date` | `int` | Optional `flags.1` | When this answer was added; only set for answers dynamically added to an open-answer poll |

## Type

[`PollAnswer`](../../type/PollAnswer/README.md)

Other constructors of this type : [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md)

## Related

[`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) , [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) , [`messageActionPollAppendAnswer`](../../constructor/messageActionPollAppendAnswer/README.md) , [`messageActionPollDeleteAnswer`](../../constructor/messageActionPollDeleteAnswer/README.md) , [`poll`](../../constructor/poll/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 179](../../layer/179/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
