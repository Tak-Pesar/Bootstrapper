[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pollResults

# pollResults

Results of poll

```tl
pollResults#ba7bb15e flags:# min:flags.0?true has_unread_votes:flags.6?true can_view_stats:flags.7?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<Peer> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> solution_media:flags.5?MessageMedia = PollResults;
```

* ID : `#ba7bb15e`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pollResults/](https://tl.liveproto.dev/constructor/pollResults/)
* Telegram docs : [core.telegram.org/constructor/pollResults](https://core.telegram.org/constructor/pollResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `min` | `true` | Flag `flags.0` | Similar to min objects, used for poll constructors that are the same for all users so they don't have the option chosen by the current user (you can use [messages.getPollResults](../../method/messages.getPollResults/README.md) to get the full poll results) |
| `has_unread_votes` | `true` | Flag `flags.6` | Whether there are unread votes in this non-anonymous poll, see polls |
| `can_view_stats` | `true` | Flag `flags.7` | Whether the current user can view detailed poll statistics |
| `results` | `Vector<`[`PollAnswerVoters`](../../type/PollAnswerVoters/README.md)`>` | Optional `flags.1` | Poll results |
| `total_voters` | `int` | Optional `flags.2` | Total number of people that voted in the poll |
| `recent_voters` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Optional `flags.3` | IDs of the last users that recently voted in the poll |
| `solution` | `string` | Optional `flags.4` | Explanation of quiz solution |
| `solution_entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.4` | Message entities for styled text in quiz solution |
| `solution_media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.5` | Optional media attachment shown alongside the quiz solution explanation |

## Type

[`PollResults`](../../type/PollResults/README.md)

## Related

[`poll`](../../constructor/poll/README.md) , [`pollAnswer`](../../constructor/pollAnswer/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 159](../../layer/159/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 109](../../layer/109/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
