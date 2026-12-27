[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / BotResults

# messages.BotResults

Result of a query to an inline bot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.BotResults/](https://tl.liveproto.dev/type/messages.BotResults/)
* Telegram docs : [core.telegram.org/type/messages.BotResults](https://core.telegram.org/type/messages.BotResults)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.botResults`](../../constructor/messages.botResults/README.md) | `#e021f2f6` | Result of a query to an inline bot |

## Signature

```tl
messages.botResults#e021f2f6 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM switch_webview:flags.3?InlineBotWebView results:Vector<BotInlineResult> cache_time:int users:Vector<User> = messages.BotResults;
```

## Used by

### Returned by 1

[`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md)

## Layer history

* [Layer 44](../../layer/44/README.md) : Added
