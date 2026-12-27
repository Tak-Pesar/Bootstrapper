[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / poll

# poll

Poll

```tl
poll#966e2dbf id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true open_answers:flags.6?true revoting_disabled:flags.7?true shuffle_answers:flags.8?true hide_results_until_close:flags.9?true creator:flags.10?true subscribers_only:flags.11?true question:TextWithEntities answers:Vector<PollAnswer> close_period:flags.4?int close_date:flags.5?int countries_iso2:flags.12?Vector<string> hash:long = Poll;
```

* ID : `#966e2dbf`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/poll/](https://tl.liveproto.dev/constructor/poll/)
* Telegram docs : [core.telegram.org/constructor/poll](https://core.telegram.org/constructor/poll)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | ID of the poll |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `closed` | `true` | Flag `flags.0` | Whether the poll is closed and doesn't accept any more answers |
| `public_voters` | `true` | Flag `flags.1` | Whether cast votes are publicly visible to all users (non-anonymous poll) |
| `multiple_choice` | `true` | Flag `flags.2` | Whether multiple options can be chosen as answer |
| `quiz` | `true` | Flag `flags.3` | Whether this is a quiz (with wrong and correct answers, results shown in the return type). When creating a poll, the correct answers are specified in [inputMediaPoll](../../constructor/inputMediaPoll/README.md).correct\_answers |
| `open_answers` | `true` | Flag `flags.6` | Whether users can add new answer options after the poll is created, see open-answer polls |
| `revoting_disabled` | `true` | Flag `flags.7` | If set, users cannot change their vote after casting it |
| `shuffle_answers` | `true` | Flag `flags.8` | Whether answer options are displayed in a randomized order to each user |
| `hide_results_until_close` | `true` | Flag `flags.9` | Whether vote results are hidden from all participants until the poll is closed |
| `creator` | `true` | Flag `flags.10` | Whether the current user created this poll |
| `subscribers_only` | `true` | Flag `flags.11` | Whether only subscribers can vote: a user may vote only if they are currently a member of the channel/supergroup and joined it at least 24 hours before the poll was posted, see subscriber-only polls |
| `question` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The question of the poll (only Premium users can use custom emoji entities here) |
| `answers` | `Vector<`[`PollAnswer`](../../type/PollAnswer/README.md)`>` | Required | The possible answers (2-poll\_answers\_max), vote using [messages.sendVote](../../method/messages.sendVote/README.md) |
| `close_period` | `int` | Optional `flags.4` | Amount of time in seconds the poll will be active after creation, up to poll\_close\_period\_max seconds. Can't be used together with close\_date |
| `close_date` | `int` | Optional `flags.5` | Point in time (Unix timestamp) when the poll will be automatically closed. Up to poll\_close\_period\_max seconds in the future; can't be used together with close\_period |
| `countries_iso2` | `Vector<string>` | Optional `flags.12` | If set, only users from the specified ISO 3166-1 alpha-2 country codes may vote, see country-restricted polls ; a user may vote only if the phone\_country\_iso2 configuration parameter is contained in this list |
| `hash` | `long` | Required | Hash for use with [messages.getPollResults](../../method/messages.getPollResults/README.md) |

## Type

[`Poll`](../../type/Poll/README.md)

## Related

[`pollAnswer`](../../constructor/pollAnswer/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) , [`updateMessagePoll`](../../constructor/updateMessagePoll/README.md) , [`buttonTypeRequestPoll`](../../constructor/buttonTypeRequestPoll/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 179](../../layer/179/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 109](../../layer/109/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
