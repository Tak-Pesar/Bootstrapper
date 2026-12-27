[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestSimpleWebView

# messages.requestSimpleWebView

Open a bot mini app

```tl
messages.requestSimpleWebView#413a3e73 flags:# from_switch_webview:flags.1?true from_side_menu:flags.2?true compact:flags.7?true fullscreen:flags.8?true bot:InputUser url:flags.3?string start_param:flags.4?string theme_params:flags.0?DataJSON platform:string = WebViewResult;
```

* ID : `#413a3e73`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestSimpleWebView/](https://tl.liveproto.dev/method/messages.requestSimpleWebView/)
* Telegram docs : [core.telegram.org/method/messages.requestSimpleWebView](https://core.telegram.org/method/messages.requestSimpleWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `from_switch_webview` | `true` | Flag `flags.1` | Whether the webapp was opened by clicking on the switch\_webview button shown on top of the inline results list returned by [messages.getInlineBotResults](../../method/messages.getInlineBotResults/README.md) |
| `from_side_menu` | `true` | Flag `flags.2` | Set this flag if opening the Mini App from the installed side menu entry |
| `compact` | `true` | Flag `flags.7` | Deprecated |
| `fullscreen` | `true` | Flag `flags.8` | Requests to open the app in fullscreen mode |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot that owns the mini app |
| `url` | `string` | Optional `flags.3` | Web app URL, if opening from a keyboard button or inline result |
| `start_param` | `string` | Optional `flags.4` | Deprecated |
| `theme_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.0` | Theme parameters |
| `platform` | `string` | Required | Short name of the application; 0-64 English letters, digits, and underscores |

## Result

[`WebViewResult`](../../type/WebViewResult/README.md)

Constructors that can be returned : [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `URL_INVALID` | Invalid URL provided |

## Related

[`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.getWebPage`](../../method/messages.getWebPage/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 163](../../layer/163/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Added
