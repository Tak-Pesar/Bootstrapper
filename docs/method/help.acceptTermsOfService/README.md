[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / acceptTermsOfService

# help.acceptTermsOfService

Accept the new terms of service

```tl
help.acceptTermsOfService#ee72f79a id:DataJSON = Bool;
```

* ID : `#ee72f79a`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.acceptTermsOfService/](https://tl.liveproto.dev/method/help.acceptTermsOfService/)
* Telegram docs : [core.telegram.org/method/help.acceptTermsOfService](https://core.telegram.org/method/help.acceptTermsOfService)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`DataJSON`](../../type/DataJSON/README.md) | Required | ID of terms of service |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DATA_JSON_INVALID` | The provided JSON data is invalid |

## Related

[`help.getTermsOfServiceUpdate`](../../method/help.getTermsOfServiceUpdate/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
