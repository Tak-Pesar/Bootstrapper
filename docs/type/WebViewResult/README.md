[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WebViewResult

# WebViewResult

Contains the webview URL with appropriate theme and user info parameters added

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WebViewResult/](https://tl.liveproto.dev/type/WebViewResult/)
* Telegram docs : [core.telegram.org/type/WebViewResult](https://core.telegram.org/type/WebViewResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md) | `#4d22ff98` | Contains the webview URL with appropriate theme and user info parameters added |

## Signature

```tl
webViewResultUrl#4d22ff98 flags:# fullsize:flags.1?true fullscreen:flags.2?true same_origin:flags.3?true query_id:flags.0?long url:string = WebViewResult;
```

## Used by

### Returned by 5

[`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
