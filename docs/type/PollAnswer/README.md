[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PollAnswer

# PollAnswer

Indicates a possible answer to a poll

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PollAnswer/](https://tl.liveproto.dev/type/PollAnswer/)
* Telegram docs : [core.telegram.org/type/PollAnswer](https://core.telegram.org/type/PollAnswer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`pollAnswer`](../../constructor/pollAnswer/README.md) | `#4b7d786a` | A possible answer of a poll |
| [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) | `#199fed96` | An answer option to add to an open-answer poll |

## Signature

```tl
pollAnswer#4b7d786a flags:# text:TextWithEntities option:bytes media:flags.0?MessageMedia added_by:flags.1?Peer date:flags.1?int = PollAnswer;
inputPollAnswer#199fed96 flags:# text:TextWithEntities media:flags.0?InputMedia = PollAnswer;
```

## Used by

### Accepted by 1

[`messages.addPollAnswer`](../../method/messages.addPollAnswer/README.md)

### Contained in 3

[`messageActionPollAppendAnswer`](../../constructor/messageActionPollAppendAnswer/README.md) , [`messageActionPollDeleteAnswer`](../../constructor/messageActionPollDeleteAnswer/README.md) , [`poll`](../../constructor/poll/README.md)

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
