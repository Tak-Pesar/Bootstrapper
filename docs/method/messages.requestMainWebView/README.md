[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestMainWebView

# messages.requestMainWebView

Open a Main Mini App

```tl
messages.requestMainWebView#c9e01e7b flags:# compact:flags.7?true fullscreen:flags.8?true peer:InputPeer bot:InputUser start_param:flags.1?string theme_params:flags.0?DataJSON platform:string = WebViewResult;
```

* ID : `#c9e01e7b`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestMainWebView/](https://tl.liveproto.dev/method/messages.requestMainWebView/)
* Telegram docs : [core.telegram.org/method/messages.requestMainWebView](https://core.telegram.org/method/messages.requestMainWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `compact` | `true` | Flag `flags.7` | If set, requests to open the mini app in compact mode (as opposed to normal or fullscreen mode). Must be set if the mode parameter of the Main Mini App link is equal to compact |
| `fullscreen` | `true` | Flag `flags.8` | If set, requests to open the mini app in fullscreen mode (as opposed to compact or normal mode). Must be set if the mode parameter of the Main Mini App link is equal to fullscreen |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Currently open chat, may be [inputPeerEmpty](../../constructor/inputPeerEmpty/README.md) if no chat is currently open |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot that owns the main mini app |
| `start_param` | `string` | Optional `flags.1` | Start parameter, if opening from a Main Mini App link |
| `theme_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.0` | Theme parameters |
| `platform` | `string` | Required | Short name of the application; 0-64 English letters, digits, and underscores |

## Result

[`WebViewResult`](../../type/WebViewResult/README.md)

Constructors that can be returned : [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.getWebPage`](../../method/messages.getWebPage/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 185](../../layer/185/README.md) : Added
