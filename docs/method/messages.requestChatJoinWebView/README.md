[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestChatJoinWebView

# messages.requestChatJoinWebView

```tl
messages.requestChatJoinWebView#ba9ee679 flags:# query_id:long theme_params:flags.0?DataJSON platform:string = WebViewResult;
```

* ID : `#ba9ee679`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestChatJoinWebView/](https://tl.liveproto.dev/method/messages.requestChatJoinWebView/)
* Telegram docs : [core.telegram.org/method/messages.requestChatJoinWebView](https://core.telegram.org/method/messages.requestChatJoinWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `query_id` | `long` | Required |  |
| `theme_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.0` |  |
| `platform` | `string` | Required |  |

## Result

[`WebViewResult`](../../type/WebViewResult/README.md)

Constructors that can be returned : [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md)

## Related

[`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.hideChatJoinRequest`](../../method/messages.hideChatJoinRequest/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.hideAllChatJoinRequests`](../../method/messages.hideAllChatJoinRequests/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
