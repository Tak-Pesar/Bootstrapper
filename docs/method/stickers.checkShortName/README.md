[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / checkShortName

# stickers.checkShortName

Check whether the given short name is available

```tl
stickers.checkShortName#284b3639 short_name:string = Bool;
```

* ID : `#284b3639`
* Schema : API , Layer 233
* Added : [Layer 130](../../layer/130/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.checkShortName/](https://tl.liveproto.dev/method/stickers.checkShortName/)
* Telegram docs : [core.telegram.org/method/stickers.checkShortName](https://core.telegram.org/method/stickers.checkShortName)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `short_name` | `string` | Required | Short name |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SHORT_NAME_INVALID` | The specified short name is invalid |
| 400 | `SHORT_NAME_OCCUPIED` | The specified short name is already in use |

## Related

[`stickers.suggestShortName`](../../method/stickers.suggestShortName/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Added
