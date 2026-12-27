[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / botResults

# messages.botResults

Result of a query to an inline bot

```tl
messages.botResults#e021f2f6 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM switch_webview:flags.3?InlineBotWebView results:Vector<BotInlineResult> cache_time:int users:Vector<User> = messages.BotResults;
```

* ID : `#e021f2f6`
* Schema : API , Layer 233
* Added : [Layer 44](../../layer/44/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.botResults/](https://tl.liveproto.dev/constructor/messages.botResults/)
* Telegram docs : [core.telegram.org/constructor/messages.botResults](https://core.telegram.org/constructor/messages.botResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `gallery` | `true` | Flag `flags.0` | Whether the result is a picture gallery |
| `query_id` | `long` | Required | Query ID |
| `next_offset` | `string` | Optional `flags.1` | The next offset to use when navigating through results |
| `switch_pm` | [`InlineBotSwitchPM`](../../type/InlineBotSwitchPM/README.md) | Optional `flags.2` | Shown as a button on top of the remaining inline result list; if clicked, redirects the user to a private chat with the bot with the specified start parameter |
| `switch_webview` | [`InlineBotWebView`](../../type/InlineBotWebView/README.md) | Optional `flags.3` | Shown as a button on top of the remaining inline result list; if clicked, opens the specified inline mode mini app |
| `results` | `Vector<`[`BotInlineResult`](../../type/BotInlineResult/README.md)`>` | Required | The results |
| `cache_time` | `int` | Required | Caching validity of the results |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the results |

## Type

[`messages.BotResults`](../../type/messages.BotResults/README.md)

## Related

[`messages.botApp`](../../constructor/messages.botApp/README.md) , [`messages.translateResult`](../../constructor/messages.translateResult/README.md) , [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md) , [`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md) , [`messages.searchResultsPositions`](../../constructor/messages.searchResultsPositions/README.md) , [`messages.botPreparedInlineMessage`](../../constructor/messages.botPreparedInlineMessage/README.md) , [`messages.botWidgetQueryAnswer`](../../constructor/messages.botWidgetQueryAnswer/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 58](../../layer/58/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Added
