[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / prolongWebView

# messages.prolongWebView

Indicate to the server (from the user side) that the user is still using a web app

```tl
messages.prolongWebView#b0d81a83 flags:# silent:flags.5?true peer:InputPeer bot:InputUser query_id:long reply_to:flags.0?InputReplyTo send_as:flags.13?InputPeer = Bool;
```

* ID : `#b0d81a83`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.prolongWebView/](https://tl.liveproto.dev/method/messages.prolongWebView/)
* Telegram docs : [core.telegram.org/method/messages.prolongWebView](https://core.telegram.org/method/messages.prolongWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.5` | Whether the inline message that will be sent by the bot on behalf of the user once the web app interaction is terminated should be sent silently (no notifications for the receivers) |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Dialog where the web app was opened |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot that owns the web app |
| `query_id` | `long` | Required | Web app interaction ID obtained from [messages.requestWebView](../../method/messages.requestWebView/README.md) |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.0` | If set, indicates that the inline message that will be sent by the bot on behalf of the user once the web app interaction is terminated should be sent in reply to the specified message or story |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.13` | Open the web app as the specified peer |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.getWebPage`](../../method/messages.getWebPage/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Added
