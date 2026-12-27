[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPollAnswer

# inputPollAnswer

An answer option to add to an open-answer poll

```tl
inputPollAnswer#199fed96 flags:# text:TextWithEntities media:flags.0?InputMedia = PollAnswer;
```

* ID : `#199fed96`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPollAnswer/](https://tl.liveproto.dev/constructor/inputPollAnswer/)
* Telegram docs : [core.telegram.org/constructor/inputPollAnswer](https://core.telegram.org/constructor/inputPollAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The answer text |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.0` | Optional media attachment to display alongside the answer |

## Type

[`PollAnswer`](../../type/PollAnswer/README.md)

Other constructors of this type : [`pollAnswer`](../../constructor/pollAnswer/README.md)

## Related

[`pollAnswer`](../../constructor/pollAnswer/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) , [`inputMessagesFilterPoll`](../../constructor/inputMessagesFilterPoll/README.md) , [`messageActionPollAppendAnswer`](../../constructor/messageActionPollAppendAnswer/README.md) , [`messageActionPollDeleteAnswer`](../../constructor/messageActionPollDeleteAnswer/README.md) , [`poll`](../../constructor/poll/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
