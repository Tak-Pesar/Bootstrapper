[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestWebView

# messages.requestWebView

Open a bot mini app, sending over user information after user confirmation

```tl
messages.requestWebView#269dc2c1 flags:# from_bot_menu:flags.4?true silent:flags.5?true compact:flags.7?true fullscreen:flags.8?true peer:InputPeer bot:InputUser url:flags.1?string start_param:flags.3?string theme_params:flags.2?DataJSON platform:string reply_to:flags.0?InputReplyTo send_as:flags.13?InputPeer = WebViewResult;
```

* ID : `#269dc2c1`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestWebView/](https://tl.liveproto.dev/method/messages.requestWebView/)
* Telegram docs : [core.telegram.org/method/messages.requestWebView](https://core.telegram.org/method/messages.requestWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `from_bot_menu` | `true` | Flag `flags.4` | Whether the webview was opened by clicking on the bot's menu button |
| `silent` | `true` | Flag `flags.5` | Whether the inline message that will be sent by the bot on behalf of the user once the web app interaction is terminated should be sent silently (no notifications for the receivers) |
| `compact` | `true` | Flag `flags.7` | If set, requests to open the mini app in compact mode (as opposed to normal or fullscreen mode). Must be set if the mode parameter of the attachment menu deep link is equal to compact |
| `fullscreen` | `true` | Flag `flags.8` | If set, requests to open the mini app in fullscreen mode (as opposed to normal or compact mode). Must be set if the mode parameter of the attachment menu deep link is equal to fullscreen |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Dialog where the web app is being opened, and where the resulting message will be sent (see the docs for more info ) |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot that owns the web app |
| `url` | `string` | Optional `flags.1` | Web app URL |
| `start_param` | `string` | Optional `flags.3` | If the web app was opened from the attachment menu using a attachment menu deep link, start\_param should contain the data from the startattach parameter |
| `theme_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.2` | Theme parameters |
| `platform` | `string` | Required | Short name of the application; 0-64 English letters, digits, and underscores |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.0` | If set, indicates that the inline message that will be sent by the bot on behalf of the user once the web app interaction is terminated should be sent in reply to the specified message or story |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.13` | Open the web app as the specified peer, sending the resulting the message as the specified peer |

## Result

[`WebViewResult`](../../type/WebViewResult/README.md)

Constructors that can be returned : [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `BOT_WEBVIEW_DISABLED` | A webview cannot be opened in the specified conditions: emitted for example if from\_bot\_menu or url are set and peer is not the chat with the bot |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PRIVACY_PREMIUM_REQUIRED` | You need a Telegram Premium subscription to send a message to this user |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |
| 400 | `THEME_PARAMS_INVALID` | The specified theme\_params field is invalid |
| 400 | `URL_INVALID` | Invalid URL provided |
| 400 | `YOU_BLOCKED_USER` | You blocked this user |

## Related

[`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.getWebPage`](../../method/messages.getWebPage/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Added
