[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getWebPagePreview

# messages.getWebPagePreview

Get preview of webpage

```tl
messages.getWebPagePreview#570d6f6f flags:# message:string entities:flags.3?Vector<MessageEntity> = messages.WebPagePreview;
```

* ID : `#570d6f6f`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getWebPagePreview/](https://tl.liveproto.dev/method/messages.getWebPagePreview/)
* Telegram docs : [core.telegram.org/method/messages.getWebPagePreview](https://core.telegram.org/method/messages.getWebPagePreview)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `message` | `string` | Required | Message from which to extract the preview |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for styled text |

## Result

[`messages.WebPagePreview`](../../type/messages.WebPagePreview/README.md)

Constructors that can be returned : [`messages.webPagePreview`](../../constructor/messages.webPagePreview/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `MESSAGE_EMPTY` | The provided message is empty |

## Related

[`messages.getWebPage`](../../method/messages.getWebPage/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md)

## Layer history

* [Layer 197](../../layer/197/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
