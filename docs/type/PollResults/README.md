[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PollResults

# PollResults

Results of poll

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PollResults/](https://tl.liveproto.dev/type/PollResults/)
* Telegram docs : [core.telegram.org/type/PollResults](https://core.telegram.org/type/PollResults)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`pollResults`](../../constructor/pollResults/README.md) | `#ba7bb15e` | Results of poll |

## Signature

```tl
pollResults#ba7bb15e flags:# min:flags.0?true has_unread_votes:flags.6?true can_view_stats:flags.7?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<Peer> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> solution_media:flags.5?MessageMedia = PollResults;
```

## Used by

### Contained in 2

[`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`updateMessagePoll`](../../constructor/updateMessagePoll/README.md)

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
