[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WebViewMessageSent

# WebViewMessageSent

Contains information about an inline message sent by a Web App on behalf of a user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WebViewMessageSent/](https://tl.liveproto.dev/type/WebViewMessageSent/)
* Telegram docs : [core.telegram.org/type/WebViewMessageSent](https://core.telegram.org/type/WebViewMessageSent)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md) | `#0c94511c` | Info about a sent inline webview message |

## Signature

```tl
webViewMessageSent#c94511c flags:# msg_id:flags.0?InputBotInlineMessageID = WebViewMessageSent;
```

## Used by

### Returned by 1

[`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
