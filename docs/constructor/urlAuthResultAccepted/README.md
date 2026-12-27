[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / urlAuthResultAccepted

# urlAuthResultAccepted

Details about an accepted authorization request, for more info click here

```tl
urlAuthResultAccepted#623a8fa0 flags:# url:flags.0?string = UrlAuthResult;
```

* ID : `#623a8fa0`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/urlAuthResultAccepted/](https://tl.liveproto.dev/constructor/urlAuthResultAccepted/)
* Telegram docs : [core.telegram.org/constructor/urlAuthResultAccepted](https://core.telegram.org/constructor/urlAuthResultAccepted)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `url` | `string` | Optional `flags.0` | If present, the URL to open in the external browser (may use a custom scheme for direct switching to another app); if absent, the login succeeded and clients should simply show a confirmation toast. Always set for bot button URL authorization and link URL authorization |

## Type

[`UrlAuthResult`](../../type/UrlAuthResult/README.md)

Other constructors of this type : [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md)

## Related

[`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md) , [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md) , [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md) , [`inlineButtonTypeUrlAuth`](../../constructor/inlineButtonTypeUrlAuth/README.md) , [`inputInlineButtonTypeUrlAuth`](../../constructor/inputInlineButtonTypeUrlAuth/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`statsURL`](../../constructor/statsURL/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
