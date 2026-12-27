[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getWebPage

# messages.getWebPage

Get instant view page

```tl
messages.getWebPage#8d9692a3 url:string hash:int = messages.WebPage;
```

* ID : `#8d9692a3`
* Schema : API , Layer 233
* Added : [Layer 59](../../layer/59/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getWebPage/](https://tl.liveproto.dev/method/messages.getWebPage/)
* Telegram docs : [core.telegram.org/method/messages.getWebPage](https://core.telegram.org/method/messages.getWebPage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | URL of IV page to fetch |
| `hash` | `int` | Required | Hash used for caching, for more info click here. Note: the usual hash generation algorithm cannot be used in this case, please re-use the [webPage](../../constructor/webPage/README.md).hash field returned by a previous call to the method, or pass 0 if this is the first call or if the previous call did not return a [webPage](../../constructor/webPage/README.md) |

## Result

[`messages.WebPage`](../../type/messages.WebPage/README.md)

Constructors that can be returned : [`messages.webPage`](../../constructor/messages.webPage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `WC_CONVERT_URL_INVALID` | WC convert URL invalid |

## Related

[`messages.getWebPagePreview`](../../method/messages.getWebPagePreview/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md)

## Layer history

* [Layer 165](../../layer/165/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Added
