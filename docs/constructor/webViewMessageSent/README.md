[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webViewMessageSent

# webViewMessageSent

Info about a sent inline webview message

```tl
webViewMessageSent#c94511c flags:# msg_id:flags.0?InputBotInlineMessageID = WebViewMessageSent;
```

* ID : `#0c94511c`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webViewMessageSent/](https://tl.liveproto.dev/constructor/webViewMessageSent/)
* Telegram docs : [core.telegram.org/constructor/webViewMessageSent](https://core.telegram.org/constructor/webViewMessageSent)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `msg_id` | [`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md) | Optional `flags.0` | Message ID |

## Type

[`WebViewMessageSent`](../../type/WebViewMessageSent/README.md)

## Related

[`messageActionWebViewDataSent`](../../constructor/messageActionWebViewDataSent/README.md) , [`messageActionWebViewDataSentMe`](../../constructor/messageActionWebViewDataSentMe/README.md) , [`updateWebViewResultSent`](../../constructor/updateWebViewResultSent/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`messageActionSecureValuesSent`](../../constructor/messageActionSecureValuesSent/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
