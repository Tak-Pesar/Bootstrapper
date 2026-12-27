[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PollAnswerVoters

# PollAnswerVoters

How users voted on a certain poll answer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PollAnswerVoters/](https://tl.liveproto.dev/type/PollAnswerVoters/)
* Telegram docs : [core.telegram.org/type/PollAnswerVoters](https://core.telegram.org/type/PollAnswerVoters)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) | `#3645230a` | A poll answer, and how users voted on it |

## Signature

```tl
pollAnswerVoters#3645230a flags:# chosen:flags.0?true correct:flags.1?true option:bytes voters:flags.2?int recent_voters:flags.2?Vector<Peer> = PollAnswerVoters;
```

## Used by

### Contained in 1

[`pollResults`](../../constructor/pollResults/README.md)

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
