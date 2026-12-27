[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / reportResultAddComment

# reportResultAddComment

The user should enter an additional comment for the moderators, and then [messages.report](../../method/messages.report/README.md) must be re-invoked, passing the comment to [messages.report](../../method/messages.report/README.md).message

```tl
reportResultAddComment#6f09ac31 flags:# optional:flags.0?true option:bytes = ReportResult;
```

* ID : `#6f09ac31`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/reportResultAddComment/](https://tl.liveproto.dev/constructor/reportResultAddComment/)
* Telegram docs : [core.telegram.org/constructor/reportResultAddComment](https://core.telegram.org/constructor/reportResultAddComment)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `optional` | `true` | Flag `flags.0` | Whether this step can be skipped by the user, passing an empty message to [messages.report](../../method/messages.report/README.md), or if a non-empty message is mandatory |
| `option` | `bytes` | Required | The [messages.report](../../method/messages.report/README.md) method must be re-invoked, passing this option to option |

## Type

[`ReportResult`](../../type/ReportResult/README.md)

Other constructors of this type : [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md)

## Related

[`reportResultReported`](../../constructor/reportResultReported/README.md) , [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`searchResultPosition`](../../constructor/searchResultPosition/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`messageActionGiveawayResults`](../../constructor/messageActionGiveawayResults/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
