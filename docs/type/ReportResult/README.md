[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReportResult

# ReportResult

Represents a report menu or result

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReportResult/](https://tl.liveproto.dev/type/ReportResult/)
* Telegram docs : [core.telegram.org/type/ReportResult](https://core.telegram.org/type/ReportResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) | `#f0e4e0b6` | The user must choose one of the following options, and then messages.report must be re-invoked, passing the option's option identifier to messages.re… |
| [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) | `#6f09ac31` | The user should enter an additional comment for the moderators, and then messages.report must be re-invoked, passing the comment to messages.report.m… |
| [`reportResultReported`](../../constructor/reportResultReported/README.md) | `#8db33c4b` | The report was sent successfully, no further actions are required |

## Signature

```tl
reportResultChooseOption#f0e4e0b6 title:string options:Vector<MessageReportOption> = ReportResult;
reportResultAddComment#6f09ac31 flags:# optional:flags.0?true option:bytes = ReportResult;
reportResultReported#8db33c4b = ReportResult;
```

## Used by

### Returned by 3

[`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`messages.report`](../../method/messages.report/README.md) , [`stories.report`](../../method/stories.report/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
