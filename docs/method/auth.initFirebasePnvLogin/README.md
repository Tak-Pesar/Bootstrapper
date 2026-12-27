[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / initFirebasePnvLogin

# auth.initFirebasePnvLogin

```tl
auth.initFirebasePnvLogin#644f15c0 flags:# except_ids:flags.0?Vector<long> api_id:int api_hash:string = auth.FirebasePnvIntent;
```

* ID : `#644f15c0`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.initFirebasePnvLogin/](https://tl.liveproto.dev/method/auth.initFirebasePnvLogin/)
* Telegram docs : [core.telegram.org/method/auth.initFirebasePnvLogin](https://core.telegram.org/method/auth.initFirebasePnvLogin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `except_ids` | `Vector<long>` | Optional `flags.0` |  |
| `api_id` | `int` | Required |  |
| `api_hash` | `string` | Required |  |

## Result

[`auth.FirebasePnvIntent`](../../type/auth.FirebasePnvIntent/README.md)

Constructors that can be returned : [`auth.firebasePnvIntent`](../../constructor/auth.firebasePnvIntent/README.md)

## Related

[`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.firebasePnvSignUp`](../../method/auth.firebasePnvSignUp/README.md) , [`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.requestFirebaseSms`](../../method/auth.requestFirebaseSms/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Changed
* [Layer 229](../../layer/229/README.md) : Added
