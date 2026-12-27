[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pollAnswerVoters

# pollAnswerVoters

A poll answer, and how users voted on it

```tl
pollAnswerVoters#3645230a flags:# chosen:flags.0?true correct:flags.1?true option:bytes voters:flags.2?int recent_voters:flags.2?Vector<Peer> = PollAnswerVoters;
```

* ID : `#3645230a`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pollAnswerVoters/](https://tl.liveproto.dev/constructor/pollAnswerVoters/)
* Telegram docs : [core.telegram.org/constructor/pollAnswerVoters](https://core.telegram.org/constructor/pollAnswerVoters)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `chosen` | `true` | Flag `flags.0` | Whether we have chosen this answer |
| `correct` | `true` | Flag `flags.1` | For quizzes, whether the option we have chosen is correct |
| `option` | `bytes` | Required | The param that has to be passed to [messages.sendVote](../../method/messages.sendVote/README.md) |
| `voters` | `int` | Optional `flags.2` | How many users voted for this option |
| `recent_voters` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Optional `flags.2` | Peers of the most recent voters for this option; mutually exclusive with voters |

## Type

[`PollAnswerVoters`](../../type/PollAnswerVoters/README.md)

## Related

[`pollAnswer`](../../constructor/pollAnswer/README.md) , [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) , [`messageActionPollAppendAnswer`](../../constructor/messageActionPollAppendAnswer/README.md) , [`messageActionPollDeleteAnswer`](../../constructor/messageActionPollDeleteAnswer/README.md) , [`poll`](../../constructor/poll/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 109](../../layer/109/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
