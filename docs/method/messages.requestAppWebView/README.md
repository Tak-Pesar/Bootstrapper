[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestAppWebView

# messages.requestAppWebView

Open a bot mini app from a direct Mini App deep link, sending over user information after user confirmation

```tl
messages.requestAppWebView#53618bce flags:# write_allowed:flags.0?true compact:flags.7?true fullscreen:flags.8?true peer:InputPeer app:InputBotApp start_param:flags.1?string theme_params:flags.2?DataJSON platform:string = WebViewResult;
```

* ID : `#53618bce`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestAppWebView/](https://tl.liveproto.dev/method/messages.requestAppWebView/)
* Telegram docs : [core.telegram.org/method/messages.requestAppWebView](https://core.telegram.org/method/messages.requestAppWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `write_allowed` | `true` | Flag `flags.0` | Set this flag if the bot is asking permission to send messages to the user as specified in the direct Mini App deep link docs, and the user agreed |
| `compact` | `true` | Flag `flags.7` | If set, requests to open the mini app in compact mode (as opposed to normal or fullscreen mode). Must be set if the mode parameter of the direct Mini App deep link is equal to compact |
| `fullscreen` | `true` | Flag `flags.8` | If set, requests to open the mini app in fullscreen mode (as opposed to compact or normal mode). Must be set if the mode parameter of the direct Mini App deep link is equal to fullscreen |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | If the client has clicked on the link in a Telegram chat, pass the chat's peer information; otherwise pass the bot's peer information, instead |
| `app` | [`InputBotApp`](../../type/InputBotApp/README.md) | Required | The app obtained by invoking [messages.getBotApp](../../method/messages.getBotApp/README.md) as specified in the direct Mini App deep link docs |
| `start_param` | `string` | Optional `flags.1` | If the startapp query string parameter is present in the direct Mini App deep link, pass it to start\_param |
| `theme_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.2` | Theme parameters |
| `platform` | `string` | Required | Short name of the application; 0-64 English letters, digits, and underscores |

## Result

[`WebViewResult`](../../type/WebViewResult/README.md)

Constructors that can be returned : [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_APP_BOT_INVALID` | The bot\_id passed in the [inputBotAppShortName](../../constructor/inputBotAppShortName/README.md) constructor is invalid |
| 400 | `BOT_APP_INVALID` | The specified bot app is invalid |
| 400 | `BOT_APP_SHORTNAME_INVALID` | The specified bot app short name is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `THEME_PARAMS_INVALID` | The specified theme\_params field is invalid |

## Related

[`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Added
