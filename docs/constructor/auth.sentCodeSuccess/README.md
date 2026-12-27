[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeSuccess

# auth.sentCodeSuccess

The user successfully authorized using future auth tokens

```tl
auth.sentCodeSuccess#2390fe44 authorization:auth.Authorization = auth.SentCode;
```

* ID : `#2390fe44`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeSuccess/](https://tl.liveproto.dev/constructor/auth.sentCodeSuccess/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeSuccess](https://core.telegram.org/constructor/auth.sentCodeSuccess)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `authorization` | [`auth.Authorization`](../../type/auth.Authorization/README.md) | Required | Authorization info |

## Type

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Other constructors of this type : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Related

[`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
