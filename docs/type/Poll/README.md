[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Poll

# Poll

Indicates a poll message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Poll/](https://tl.liveproto.dev/type/Poll/)
* Telegram docs : [core.telegram.org/type/Poll](https://core.telegram.org/type/Poll)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`poll`](../../constructor/poll/README.md) | `#966e2dbf` | Poll |

## Signature

```tl
poll#966e2dbf id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true open_answers:flags.6?true revoting_disabled:flags.7?true shuffle_answers:flags.8?true hide_results_until_close:flags.9?true creator:flags.10?true subscribers_only:flags.11?true question:TextWithEntities answers:Vector<PollAnswer> close_period:flags.4?int close_date:flags.5?int countries_iso2:flags.12?Vector<string> hash:long = Poll;
```

## Used by

### Contained in 3

[`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`updateMessagePoll`](../../constructor/updateMessagePoll/README.md)

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
