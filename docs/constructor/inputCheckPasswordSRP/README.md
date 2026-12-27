[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputCheckPasswordSRP

# inputCheckPasswordSRP

Constructor for checking the validity of a 2FA SRP password (see SRP)

```tl
inputCheckPasswordSRP#d27ff082 srp_id:long A:bytes M1:bytes = InputCheckPasswordSRP;
```

* ID : `#d27ff082`
* Schema : API , Layer 233
* Added : [Layer 84](../../layer/84/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputCheckPasswordSRP/](https://tl.liveproto.dev/constructor/inputCheckPasswordSRP/)
* Telegram docs : [core.telegram.org/constructor/inputCheckPasswordSRP](https://core.telegram.org/constructor/inputCheckPasswordSRP)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `srp_id` | `long` | Required | SRP ID |
| `A` | `bytes` | Required | A parameter (see SRP) |
| `M1` | `bytes` | Required | M1 parameter (see SRP) |

## Type

[`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md)

Other constructors of this type : [`inputCheckPasswordEmpty`](../../constructor/inputCheckPasswordEmpty/README.md)

## Related

[`inputCheckPasswordEmpty`](../../constructor/inputCheckPasswordEmpty/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`inputAppEvent`](../../constructor/inputAppEvent/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Added
