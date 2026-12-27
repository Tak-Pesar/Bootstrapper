[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendWebViewResultMessage

# messages.sendWebViewResultMessage

Terminate webview interaction started with [messages.requestWebView](../../method/messages.requestWebView/README.md), sending the specified message to the chat on behalf of the user

```tl
messages.sendWebViewResultMessage#a4314f5 bot_query_id:string result:InputBotInlineResult = WebViewMessageSent;
```

* ID : `#0a4314f5`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendWebViewResultMessage/](https://tl.liveproto.dev/method/messages.sendWebViewResultMessage/)
* Telegram docs : [core.telegram.org/method/messages.sendWebViewResultMessage](https://core.telegram.org/method/messages.sendWebViewResultMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_query_id` | `string` | Required | Webview interaction ID obtained from [messages.requestWebView](../../method/messages.requestWebView/README.md) |
| `result` | [`InputBotInlineResult`](../../type/InputBotInlineResult/README.md) | Required | Message to send |

## Result

[`WebViewMessageSent`](../../type/WebViewMessageSent/README.md)

Constructors that can be returned : [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `QUERY_ID_INVALID` | The query ID is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.sendScheduledMessages`](../../method/messages.sendScheduledMessages/README.md) , [`messages.viewSponsoredMessage`](../../method/messages.viewSponsoredMessage/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
