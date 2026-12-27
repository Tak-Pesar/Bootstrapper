[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webViewResultUrl

# webViewResultUrl

Contains the webview URL with appropriate theme and user info parameters added

```tl
webViewResultUrl#4d22ff98 flags:# fullsize:flags.1?true fullscreen:flags.2?true same_origin:flags.3?true query_id:flags.0?long url:string = WebViewResult;
```

* ID : `#4d22ff98`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webViewResultUrl/](https://tl.liveproto.dev/constructor/webViewResultUrl/)
* Telegram docs : [core.telegram.org/constructor/webViewResultUrl](https://core.telegram.org/constructor/webViewResultUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `fullsize` | `true` | Flag `flags.1` | If set, the app must be opened in fullsize mode instead of compact mode |
| `fullscreen` | `true` | Flag `flags.2` | If set, the app must be opened in fullscreen |
| `same_origin` | `true` | Flag `flags.3` |  |
| `query_id` | `long` | Optional `flags.0` | Webview session ID (only returned by inline button mini apps, menu button mini apps, attachment menu mini apps) |
| `url` | `string` | Required | Webview URL to open |

## Type

[`WebViewResult`](../../type/WebViewResult/README.md)

## Related

[`updateWebViewResultSent`](../../constructor/updateWebViewResultSent/README.md) , [`joinChatBotResultWebView`](../../constructor/joinChatBotResultWebView/README.md) , [`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md) , [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md) , [`inlineBotWebView`](../../constructor/inlineBotWebView/README.md) , [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md) , [`buttonTypeSimpleWebView`](../../constructor/buttonTypeSimpleWebView/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Added
